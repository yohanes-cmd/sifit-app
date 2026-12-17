<?php

namespace App\Http\Controllers;

use App\Models\SkmResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SkmResponseController extends Controller
{
    /**
     * Store a newly submitted public SKM satisfaction response.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_responden' => ['required', 'string', 'max:120'],
            'instansi' => ['nullable', 'string', 'max:150'],
            'layanan_dinilai' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_responden.required' => 'Nama lengkap wajib diisi.',
            'rating.required' => 'Silakan pilih tingkat kepuasan (1-5 bintang).',
            'rating.between' => 'Nilai kepuasan harus antara 1 sampai 5.',
        ]);

        SkmResponse::create([
            'nama_responden' => trim($validated['nama_responden']),
            'instansi' => ! empty($validated['instansi']) ? trim($validated['instansi']) : 'Masyarakat Umum',
            'layanan_dinilai' => ! empty($validated['layanan_dinilai']) ? trim($validated['layanan_dinilai']) : 'Layanan Portal SIFIT',
            'rating' => (int) $validated['rating'],
            'komentar' => ! empty($validated['komentar']) ? trim($validated['komentar']) : null,
            'is_published' => true,
            'submitted_at' => now(),
        ]);

        return redirect()->to(route('frontend.home').'#skm-banner')
            ->with('skm_success', 'Terima kasih! Penilaian kepuasan (SKM) Anda telah berhasil dikirim dan ditampilkan.');
    }

    /**
     * Toggle visibility of an SKM response on the public portal.
     */
    public function togglePublish(SkmResponse $skmResponse): RedirectResponse
    {
        $skmResponse->update([
            'is_published' => ! $skmResponse->is_published,
        ]);

        return redirect()->route('site-settings.index')
            ->with('success', 'Status tampilan responden SKM berhasil diperbarui.')
            ->with('active_tab', 'skm');
    }

    /**
     * Remove an SKM response from storage.
     */
    public function destroy(SkmResponse $skmResponse): RedirectResponse
    {
        $skmResponse->delete();

        return redirect()->route('site-settings.index')
            ->with('success', 'Data responden SKM berhasil dihapus.')
            ->with('active_tab', 'skm');
    }
}
