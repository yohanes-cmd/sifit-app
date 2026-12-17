<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SkmBannerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_frontend_home_displays_skm_banner_when_active(): void
    {
        SiteSetting::set('skm_aktif', '1', 'skm');
        SiteSetting::set('skm_badge', 'Survei Kepuasan Masyarakat (SKM)', 'skm');
        SiteSetting::set('skm_judul', 'Bantu Tingkatkan Layanan Farmasi SIFIT', 'skm');
        SiteSetting::set('skm_deskripsi', 'Isi survei singkat kami untuk pelayanan lebih baik.', 'skm');
        SiteSetting::set('skm_nilai_ikm', '92.40', 'skm');
        SiteSetting::set('skm_predikat', 'Sangat Baik', 'skm');
        SiteSetting::set('skm_periode', 'Semester I 2026', 'skm');
        SiteSetting::set('skm_label_tombol', 'Isi Survei SKM Sekarang', 'skm');
        SiteSetting::set('skm_link_url', 'https://forms.example.com/skm-sifit', 'skm');

        $response = $this->get(route('frontend.home'));

        $response->assertStatus(200);
        $response->assertSee('id="skm-banner"', false);
        $response->assertSee('Bantu Tingkatkan Layanan Farmasi SIFIT');
        $response->assertSee('92.40');
        $response->assertSee('Sangat Baik');
        $response->assertSee('Isi Survei SKM Sekarang');
        $response->assertSee('https://forms.example.com/skm-sifit');
    }

    public function test_frontend_home_hides_skm_banner_when_inactive(): void
    {
        SiteSetting::set('skm_aktif', '0', 'skm');
        SiteSetting::set('skm_judul', 'Banner SKM Tersembunyi', 'skm');

        $response = $this->get(route('frontend.home'));

        $response->assertStatus(200);
        $response->assertDontSee('id="skm-banner"', false);
        $response->assertDontSee('Banner SKM Tersembunyi');
    }

    public function test_authenticated_user_can_update_skm_banner_settings_and_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $image = UploadedFile::fake()->image('qr-skm.png', 300, 300);

        $response = $this->actingAs($user)->put(route('site-settings.update'), [
            'active_tab' => 'skm',
            'skm_aktif' => '1',
            'skm_badge' => 'SKM Resmi',
            'skm_judul' => 'Survei Kepuasan Publik SIFIT',
            'skm_deskripsi' => 'Berikan penilaian layanan kami.',
            'skm_nilai_ikm' => '91.25',
            'skm_predikat' => 'Sangat Baik',
            'skm_periode' => 'Triwulan II 2026',
            'skm_label_tombol' => 'Mulai Survei',
            'skm_link_url' => 'https://skm.riau.go.id/sifit',
            'skm_gambar' => $image,
        ]);

        $response->assertRedirect(route('site-settings.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('active_tab', 'skm');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'skm_judul',
            'value' => 'Survei Kepuasan Publik SIFIT',
        ]);
        $this->assertDatabaseHas('site_settings', [
            'key' => 'skm_link_url',
            'value' => 'https://skm.riau.go.id/sifit',
        ]);

        $storedPath = SiteSetting::where('key', 'skm_gambar')->value('value');
        $this->assertNotEmpty($storedPath);
        Storage::disk('public')->assertExists($storedPath);

        $removeResponse = $this->actingAs($user)->put(route('site-settings.update'), [
            'active_tab' => 'skm',
            'skm_aktif' => '1',
            'skm_hapus_gambar' => '1',
        ]);

        $removeResponse->assertRedirect(route('site-settings.index'));
        Storage::disk('public')->assertMissing($storedPath);
        $this->assertSame('', (string) SiteSetting::where('key', 'skm_gambar')->value('value'));
    }

    public function test_skm_banner_update_validates_url_and_image(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('site-settings.update'), [
            'active_tab' => 'skm',
            'skm_link_url' => 'bukan-url-valid',
            'skm_gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors(['skm_link_url', 'skm_gambar']);
    }
}
