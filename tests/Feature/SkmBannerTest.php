<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\SkmResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SkmBannerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_frontend_home_displays_skm_banner_and_published_respondents(): void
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

        SkmResponse::create([
            'nama_responden' => 'Apt. Rina Marlina',
            'instansi' => 'Puskesmas Sukajadi',
            'layanan_dinilai' => 'Permohonan & Distribusi Obat OPD',
            'rating' => 5,
            'komentar' => 'Pelayanan cepat dan jelas.',
            'is_published' => true,
            'submitted_at' => now(),
        ]);

        SkmResponse::create([
            'nama_responden' => 'Responden Tersembunyi',
            'instansi' => 'Internal',
            'rating' => 2,
            'is_published' => false,
            'submitted_at' => now(),
        ]);

        $response = $this->get(route('frontend.home'));

        $response->assertStatus(200);
        $response->assertSee('id="skm-banner"', false);
        $response->assertSee('Bantu Tingkatkan Layanan Farmasi SIFIT');
        $response->assertSee('92.40');
        $response->assertSee('Sangat Baik');
        $response->assertSee('Isi Survei SKM Sekarang');
        $response->assertSee('https://forms.example.com/skm-sifit');
        $response->assertSee('Apt. Rina Marlina');
        $response->assertSee('Puskesmas Sukajadi');
        $response->assertSee('Pelayanan cepat dan jelas.');
        $response->assertDontSee('Responden Tersembunyi');
    }

    public function test_visitor_can_submit_skm_response_and_see_it_on_home(): void
    {
        SiteSetting::set('skm_aktif', '1', 'skm');

        $response = $this->post(route('frontend.skm.store'), [
            'nama_responden' => 'dr. Andi Pratama',
            'instansi' => 'RSUD Arifin Achmad',
            'layanan_dinilai' => 'Informasi & Ketersediaan Farmasi',
            'rating' => 5,
            'komentar' => 'Informasi sangat membantu.',
        ]);

        $response->assertRedirect(route('frontend.home').'#skm-banner');
        $response->assertSessionHas('skm_success');

        $this->assertDatabaseHas('skm_responses', [
            'nama_responden' => 'dr. Andi Pratama',
            'instansi' => 'RSUD Arifin Achmad',
            'rating' => 5,
            'is_published' => true,
        ]);

        $homeResponse = $this->get(route('frontend.home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('dr. Andi Pratama');
        $homeResponse->assertSee('RSUD Arifin Achmad');
    }

    public function test_skm_submission_requires_name_and_valid_rating(): void
    {
        $response = $this->post(route('frontend.skm.store'), [
            'nama_responden' => '',
            'rating' => 9,
        ]);

        $response->assertSessionHasErrors(['nama_responden', 'rating']);
    }

    public function test_authenticated_user_can_toggle_and_delete_skm_response(): void
    {
        $user = User::factory()->create();
        $skm = SkmResponse::create([
            'nama_responden' => 'Siti Aminah',
            'instansi' => 'Masyarakat Umum',
            'rating' => 5,
            'is_published' => true,
            'submitted_at' => now(),
        ]);

        $toggleResponse = $this->actingAs($user)->patch(route('skm-responses.toggle', $skm));
        $toggleResponse->assertRedirect(route('site-settings.index'));
        $this->assertFalse($skm->fresh()->is_published);

        $deleteResponse = $this->actingAs($user)->delete(route('skm-responses.destroy', $skm));
        $deleteResponse->assertRedirect(route('site-settings.index'));
        $this->assertDatabaseMissing('skm_responses', ['id' => $skm->id]);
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
