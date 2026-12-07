<?php

namespace App\Http\Controllers;

use App\Exports\MasterObatExport;
use App\Models\MasterObat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MasterObatController extends Controller
{
    /**
     * Display a listing of Master Obat.
     */
    public function index(Request $request): View
    {
        $kategoriMode = $request->get('kategori', 'Obat');
        if (! in_array($kategoriMode, ['Obat', 'Logistik', 'all'], true)) {
            $kategoriMode = 'Obat';
        }

        return $this->renderIndex($request, $kategoriMode);
    }

    /**
     * Display a listing of Master Logistik.
     */
    public function indexLogistik(Request $request): View
    {
        return $this->renderIndex($request, 'Logistik');
    }

    /**
     * Shared listing logic for Master Obat and Master Logistik.
     */
    private function renderIndex(Request $request, string $kategoriMode): View
    {
        $search = $request->get('search');

        $query = MasterObat::withSum('stokObats as total_stok', 'jumlah')->latest();

        if ($kategoriMode === 'Logistik') {
            $query->where('kategori', 'Logistik');
        } elseif ($kategoriMode === 'Obat') {
            $query->where('kategori', '!=', 'Logistik');
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_obat', 'like', "%{$search}%")
                    ->orWhere('nama_obat', 'like', "%{$search}%")
                    ->orWhere('no_batch', 'like', "%{$search}%")
                    ->orWhere('kode_kemkes', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $masterObats = $query->paginate(15)->withQueryString();
        $totalObat = MasterObat::where('kategori', '!=', 'Logistik')->count();
        $totalLogistik = MasterObat::where('kategori', 'Logistik')->count();

        return view('master-obat.index', compact('masterObats', 'kategoriMode', 'totalObat', 'totalLogistik'));
    }

    /**
     * Show the form for creating a new Master Obat.
     */
    public function create(Request $request): View
    {
        $kategoriMode = $request->get('kategori') === 'Logistik' ? 'Logistik' : 'Obat';

        return $this->renderCreate($kategoriMode);
    }

    /**
     * Show the form for creating a new Master Logistik.
     */
    public function createLogistik(): View
    {
        return $this->renderCreate('Logistik');
    }

    /**
     * Shared create form renderer.
     */
    private function renderCreate(string $kategoriMode): View
    {
        // Generate automatic sequential kode obat/logistik (5 digits, e.g. 07197 or 00001)
        $latest = MasterObat::whereRaw('kode_obat REGEXP "^[0-9]+$"')->orderByRaw('CAST(kode_obat AS UNSIGNED) DESC')->first();
        if ($latest && is_numeric($latest->kode_obat)) {
            $nextCode = sprintf('%05d', (int) $latest->kode_obat + 1);
        } else {
            $maxId = (int) MasterObat::max('id');
            $nextCode = sprintf('%05d', $maxId + 1);
        }

        // Check user role permissions for Obat vs Logistik buttons
        $user = Auth::user();
        $isFarmasiOnly = false;
        $isLogistikOnly = false;

        if ($user) {
            $roles = $user->roles->pluck('name')->map(fn ($r) => strtolower($r))->toArray();
            $userOpd = strtolower($user->opd ?? '');

            if (in_array('farmasi', $roles) || str_contains($userOpd, 'farmasi')) {
                $isFarmasiOnly = true;
                $kategoriMode = 'Obat';
            } elseif (in_array('logistik', $roles) || str_contains($userOpd, 'logistik')) {
                $isLogistikOnly = true;
                $kategoriMode = 'Logistik';
            }
        }

        return view('master-obat.create', compact('nextCode', 'isFarmasiOnly', 'isLogistikOnly', 'kategoriMode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_obat' => 'required|string|max:100|unique:master_obats,kode_obat',
            'nama_obat' => 'required|string|max:255',
            'no_batch' => 'nullable|string|max:100',
            'kode_kemkes' => 'nullable|string|max:100',
            'batch_obat' => 'nullable|string|max:100',
            'kategori' => 'required|in:Obat,Logistik',
            'satuan' => 'nullable|string|max:50',
            'harga' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:published,draft,inactive',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_obat.required' => 'Kode Obat/Logistik wajib diisi.',
            'kode_obat.unique' => 'Kode Obat/Logistik ini sudah digunakan oleh data lain.',
            'nama_obat.required' => 'Nama Obat/Logistik wajib diisi.',
            'kategori.required' => 'Pilih jenis kategori (Obat atau Logistik).',
        ]);

        $validated['slug'] = Str::slug($validated['nama_obat']).'-'.time();
        $validated['no_batch'] = $request->input('no_batch') ?: $request->input('batch_obat');
        $validated['kode_kemkes'] = $validated['kategori'] === 'Logistik' ? $request->input('kode_kemkes') : null;
        unset($validated['batch_obat']);
        $validated['satuan'] = $validated['satuan'] ?? 'Pcs';
        $validated['harga'] = $validated['harga'] ?? 0;
        $validated['status'] = $validated['status'] ?? 'published';

        // Regulasi Kefarmasian: Jika jenis Obat Keras dipilih, mutlak wajib resep dokter
        $isKeras = $validated['kategori'] === 'Obat'
            && ($request->input('golongan_obat') === 'Obat Keras' || $request->boolean('requires_prescription'));
        $validated['requires_prescription'] = $isKeras;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/master_obat'), $filename);
            $validated['gambar'] = 'uploads/master_obat/'.$filename;
        }

        $created = MasterObat::create($validated);

        $redirectRoute = $created->kategori === 'Logistik' ? 'master-logistik.index' : 'master-obat.index';
        $label = $created->kategori === 'Logistik' ? 'Master Logistik' : 'Master Obat';

        return redirect()->route($redirectRoute)->with('success', "{$label} berhasil ditambahkan ke katalog!");
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): RedirectResponse
    {
        return redirect()->route('master-obat.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $masterObat = MasterObat::findOrFail($id);

        $user = Auth::user();
        $isFarmasiOnly = false;
        $isLogistikOnly = false;

        if ($user) {
            $roles = $user->roles->pluck('name')->map(fn ($r) => strtolower($r))->toArray();
            $userOpd = strtolower($user->opd ?? '');

            if (in_array('farmasi', $roles) || str_contains($userOpd, 'farmasi')) {
                $isFarmasiOnly = true;
            } elseif (in_array('logistik', $roles) || str_contains($userOpd, 'logistik')) {
                $isLogistikOnly = true;
            }
        }

        return view('master-obat.edit', compact('masterObat', 'isFarmasiOnly', 'isLogistikOnly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $masterObat = MasterObat::findOrFail($id);

        $validated = $request->validate([
            'kode_obat' => 'required|string|max:100|unique:master_obats,kode_obat,'.$id,
            'nama_obat' => 'required|string|max:255',
            'no_batch' => 'nullable|string|max:100',
            'kode_kemkes' => 'nullable|string|max:100',
            'batch_obat' => 'nullable|string|max:100',
            'kategori' => 'required|in:Obat,Logistik',
            'satuan' => 'nullable|string|max:50',
            'harga' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:published,draft,inactive',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_obat.required' => 'Kode Obat/Logistik wajib diisi.',
            'kode_obat.unique' => 'Kode Obat/Logistik ini sudah digunakan oleh data lain.',
            'nama_obat.required' => 'Nama Obat/Logistik wajib diisi.',
            'kategori.required' => 'Pilih jenis kategori (Obat atau Logistik).',
        ]);

        $validated['slug'] = Str::slug($validated['nama_obat']).'-'.time();
        $validated['no_batch'] = $request->input('no_batch') ?: $request->input('batch_obat');
        $validated['kode_kemkes'] = $validated['kategori'] === 'Logistik' ? $request->input('kode_kemkes') : null;
        unset($validated['batch_obat']);
        $validated['satuan'] = $validated['satuan'] ?? $masterObat->satuan ?? 'Pcs';
        $validated['harga'] = $validated['harga'] ?? $masterObat->harga ?? 0;
        $validated['status'] = $validated['status'] ?? $masterObat->status ?? 'published';

        // Regulasi Kefarmasian: Jika jenis Obat Keras dipilih, mutlak wajib resep dokter
        $isKeras = $validated['kategori'] === 'Obat'
            && ($request->input('golongan_obat') === 'Obat Keras' || $request->boolean('requires_prescription'));
        $validated['requires_prescription'] = $isKeras;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/master_obat'), $filename);
            $validated['gambar'] = 'uploads/master_obat/'.$filename;

            if ($masterObat->gambar && file_exists(public_path($masterObat->gambar))) {
                @unlink(public_path($masterObat->gambar));
            }
        }

        $masterObat->update($validated);

        $redirectRoute = $masterObat->kategori === 'Logistik' ? 'master-logistik.index' : 'master-obat.index';
        $label = $masterObat->kategori === 'Logistik' ? 'Master Logistik' : 'Master Obat';

        return redirect()->route($redirectRoute)->with('success', "Data {$label} berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $masterObat = MasterObat::findOrFail($id);
        $isLogistik = $masterObat->kategori === 'Logistik';

        if ($masterObat->gambar && file_exists(public_path($masterObat->gambar))) {
            @unlink(public_path($masterObat->gambar));
        }

        $masterObat->delete();

        $redirectRoute = $isLogistik ? 'master-logistik.index' : 'master-obat.index';

        return redirect()->route($redirectRoute)->with('success', 'Data Master '.($isLogistik ? 'Logistik' : 'Obat').' berhasil dihapus.');
    }

    /**
     * Export Master Obat to Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $search = $request->get('search');
        $kategori = $request->get('kategori', 'Obat');

        return Excel::download(new MasterObatExport($search, $kategori), 'Master_'.$kategori.'_'.date('Y-m-d').'.xlsx');
    }

    /**
     * Export Master Logistik to Excel.
     */
    public function exportExcelLogistik(Request $request): BinaryFileResponse
    {
        $search = $request->get('search');

        return Excel::download(new MasterObatExport($search, 'Logistik'), 'Master_Logistik_'.date('Y-m-d').'.xlsx');
    }

    /**
     * Export Master Obat to CSV.
     */
    public function exportCsv(Request $request): BinaryFileResponse
    {
        $search = $request->get('search');
        $kategori = $request->get('kategori', 'Obat');

        return Excel::download(new MasterObatExport($search, $kategori), 'Master_'.$kategori.'_'.date('Y-m-d').'.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Export Master Logistik to CSV.
     */
    public function exportCsvLogistik(Request $request): BinaryFileResponse
    {
        $search = $request->get('search');

        return Excel::download(new MasterObatExport($search, 'Logistik'), 'Master_Logistik_'.date('Y-m-d').'.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Print View for Master Obat.
     */
    public function print(Request $request): View
    {
        return $this->renderPrint($request, $request->get('kategori', 'Obat'));
    }

    /**
     * Print View for Master Logistik.
     */
    public function printLogistik(Request $request): View
    {
        return $this->renderPrint($request, 'Logistik');
    }

    /**
     * Shared print renderer.
     */
    private function renderPrint(Request $request, string $kategoriMode): View
    {
        $search = $request->get('search');
        $query = MasterObat::latest();

        if ($kategoriMode === 'Logistik') {
            $query->where('kategori', 'Logistik');
        } elseif ($kategoriMode === 'Obat') {
            $query->where('kategori', '!=', 'Logistik');
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_obat', 'like', "%{$search}%")
                    ->orWhere('nama_obat', 'like', "%{$search}%")
                    ->orWhere('no_batch', 'like', "%{$search}%")
                    ->orWhere('kode_kemkes', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $masterObats = $query->get();

        return view('master-obat.print', compact('masterObats', 'kategoriMode'));
    }

    /**
     * Saklar Cepat (1-Click Toggle): Ubah status publikasi etalase katalog.
     */
    public function toggleStatus(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $masterObat = MasterObat::findOrFail($id);
        $newStatus = ($masterObat->status === 'published') ? 'draft' : 'published';
        $masterObat->update(['status' => $newStatus]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'is_published' => ($newStatus === 'published'),
                'message' => 'Status etalase '.$masterObat->nama_obat.' berhasil diubah menjadi: '.($newStatus === 'published' ? 'Published (Tayang di Katalog Publik)' : 'Unpublished (Disembunyikan dari Publik)'),
            ]);
        }

        return redirect()->back()->with('success', 'Status etalase obat '.$masterObat->nama_obat.' berhasil diubah menjadi: '.($newStatus === 'published' ? 'Published' : 'Draft / Unpublished'));
    }
}
