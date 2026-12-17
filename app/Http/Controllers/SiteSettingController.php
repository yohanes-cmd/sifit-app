<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\SkmResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Display the site settings management page.
     */
    public function index(): View
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        $skmResponses = SkmResponse::orderByDesc('submitted_at')->orderByDesc('id')->take(30)->get();

        return view('pengaturan.site_settings.index', compact('settings', 'skmResponses'));
    }

    /**
     * Update the site settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'skm_aktif' => ['nullable', 'in:0,1'],
            'skm_badge' => ['nullable', 'string', 'max:100'],
            'skm_judul' => ['nullable', 'string', 'max:200'],
            'skm_deskripsi' => ['nullable', 'string', 'max:1000'],
            'skm_nilai_ikm' => ['nullable', 'string', 'max:20'],
            'skm_predikat' => ['nullable', 'string', 'max:50'],
            'skm_periode' => ['nullable', 'string', 'max:100'],
            'skm_label_tombol' => ['nullable', 'string', 'max:100'],
            'skm_link_url' => ['nullable', 'url', 'max:500'],
            'skm_gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'skm_hapus_gambar' => ['nullable', 'in:0,1'],
        ]);

        $fields = [
            // Beranda
            'beranda_hero_ringkasan' => 'tentang',

            // Tentang & Profil
            'tentang_judul' => 'tentang',
            'tentang_tagline' => 'tentang',
            'tentang_instansi' => 'tentang',
            'tentang_motto' => 'tentang',
            'tentang_deskripsi' => 'tentang',

            // Visi & Misi
            'visi_sifit' => 'visi_misi',
            'misi_sifit' => 'visi_misi',

            // Sasaran / Nilai
            'tujuan_1_judul' => 'tujuan',
            'tujuan_1_isi' => 'tujuan',
            'tujuan_2_judul' => 'tujuan',
            'tujuan_2_isi' => 'tujuan',
            'tujuan_3_judul' => 'tujuan',
            'tujuan_3_isi' => 'tujuan',

            // Kontak & Lokasi
            'kontak_alamat' => 'kontak',
            'kontak_telepon' => 'kontak',
            'kontak_email' => 'kontak',
            'kontak_jam_layanan' => 'kontak',
            'kontak_maps_embed' => 'kontak',

            // Banner SKM (Survei Kepuasan Masyarakat)
            'skm_aktif' => 'skm',
            'skm_badge' => 'skm',
            'skm_judul' => 'skm',
            'skm_deskripsi' => 'skm',
            'skm_nilai_ikm' => 'skm',
            'skm_predikat' => 'skm',
            'skm_periode' => 'skm',
            'skm_label_tombol' => 'skm',
            'skm_link_url' => 'skm',
        ];

        foreach ($fields as $key => $group) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group);
            }
        }

        $this->handleSkmImage($request, $validated);

        SiteSetting::clearCache();

        $activeTab = $request->input('active_tab', 'profil');

        return redirect()->route('site-settings.index')
            ->with('success', 'Konten profil dan informasi SIFIT berhasil diperbarui!')
            ->with('active_tab', $activeTab);
    }

    /**
     * Handle upload or removal of the optional SKM banner image/QR code.
     *
     * @param  array<string, mixed>  $validated
     */
    private function handleSkmImage(Request $request, array $validated): void
    {
        $currentImage = SiteSetting::where('key', 'skm_gambar')->value('value');

        if (($validated['skm_hapus_gambar'] ?? '0') === '1' && ! $request->hasFile('skm_gambar')) {
            if ($currentImage && Storage::disk('public')->exists($currentImage)) {
                Storage::disk('public')->delete($currentImage);
            }
            SiteSetting::set('skm_gambar', '', 'skm');

            return;
        }

        if ($request->hasFile('skm_gambar')) {
            if ($currentImage && Storage::disk('public')->exists($currentImage)) {
                Storage::disk('public')->delete($currentImage);
            }

            $path = $request->file('skm_gambar')->store('skm', 'public');
            SiteSetting::set('skm_gambar', $path, 'skm');
        }
    }
}
