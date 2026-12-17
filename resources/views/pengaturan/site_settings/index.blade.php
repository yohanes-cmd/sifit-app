@extends('layouts.app')
@section('title', 'Kelola Konten Tentang SIFIT & Kontak - SIFIT')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Kelola Konten Tentang SIFIT & Informasi Publik</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="#">Pengaturan</a></li>
                            <li class="breadcrumb-item active">Konten SIFIT</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="las la-check-circle me-1 fs-5 align-middle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="las la-exclamation-circle me-1 fs-5 align-middle"></i>
            <strong>Gagal menyimpan!</strong> Harap periksa kolom isian yang belum lengkap atau tidak valid.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <form action="{{ route('site-settings.update') }}" method="POST" id="siteSettingsForm" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <input type="hidden" name="active_tab" id="active_tab_input" value="{{ old('active_tab', 'profil') }}">

            <div class="card-header bg-white border-bottom">
                <ul class="nav nav-tabs card-header-tabs" id="settingTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab" onclick="document.getElementById('active_tab_input').value='profil'">
                            <i class="las la-info-circle me-1"></i> Profil & Beranda
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="visimisi-tab" data-bs-toggle="tab" data-bs-target="#visimisi" type="button" role="tab" onclick="document.getElementById('active_tab_input').value='visimisi'">
                            <i class="las la-bullseye me-1"></i> Visi & Misi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="tujuan-tab" data-bs-toggle="tab" data-bs-target="#tujuan" type="button" role="tab" onclick="document.getElementById('active_tab_input').value='tujuan'">
                            <i class="las la-star me-1"></i> Nilai & Sasaran Layanan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="kontak-tab" data-bs-toggle="tab" data-bs-target="#kontak" type="button" role="tab" onclick="document.getElementById('active_tab_input').value='kontak'">
                            <i class="las la-phone me-1"></i> Kontak & Jam Layanan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="skm-tab" data-bs-toggle="tab" data-bs-target="#skm" type="button" role="tab" onclick="document.getElementById('active_tab_input').value='skm'">
                            <i class="las la-poll-h me-1"></i> Banner SKM
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="settingTabsContent">

                    {{-- TAB 1: PROFIL & TENTANG SIFIT --}}
                    <div class="tab-pane fade show active" id="profil" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Ringkasan Sambutan Beranda (Hero)</label>
                            <textarea name="beranda_hero_ringkasan" class="form-control" rows="3">{{ old('beranda_hero_ringkasan', $settings['beranda_hero_ringkasan'] ?? '') }}</textarea>
                            <small class="text-muted">Teks pengantar ringkas dan padat khusus untuk banner halaman Beranda depan (1-2 kalimat).</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Judul Halaman Tentang Kami</label>
                            <input type="text" name="tentang_judul" class="form-control" value="{{ old('tentang_judul', $settings['tentang_judul'] ?? '') }}" required>
                            <small class="text-muted">Ditampilkan sebagai judul utama pada halaman Tentang Kami.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-dark">Nama Instansi Pengelola</label>
                                <input type="text" name="tentang_instansi" class="form-control" value="{{ old('tentang_instansi', $settings['tentang_instansi'] ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-dark">Tagline / Sub-label</label>
                                <input type="text" name="tentang_tagline" class="form-control" value="{{ old('tentang_tagline', $settings['tentang_tagline'] ?? '') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Motto Pelayanan</label>
                            <input type="text" name="tentang_motto" class="form-control" value="{{ old('tentang_motto', $settings['tentang_motto'] ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Deskripsi Lengkap Tentang SIFIT (Khusus Halaman Tentang Kami)</label>
                            <textarea name="tentang_deskripsi" class="form-control" rows="8" required>{{ old('tentang_deskripsi', $settings['tentang_deskripsi'] ?? '') }}</textarea>
                            <small class="text-muted">Narasi profil mendalam, dasar hukum, dan fungsi UPT Instalasi Farmasi (tampil di halaman Tentang Kami).</small>
                        </div>
                    </div>

                    {{-- TAB 2: VISI & MISI --}}
                    <div class="tab-pane fade" id="visimisi" role="tabpanel">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Visi SIFIT Riau</label>
                            <textarea name="visi_sifit" class="form-control" rows="4" required>{{ old('visi_sifit', $settings['visi_sifit'] ?? '') }}</textarea>
                            <small class="text-muted">Pernyataan visi utama pelayanan informasi kefarmasian SIFIT.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Misi SIFIT Riau</label>
                            <textarea name="misi_sifit" class="form-control" rows="6" required>{{ old('misi_sifit', $settings['misi_sifit'] ?? '') }}</textarea>
                            <small class="text-muted">Tuliskan tiap poin misi pada baris baru (tekan Enter untuk baris baru). Sistem otomatis menampilkannya sebagai daftar poin berurutan.</small>
                        </div>
                    </div>

                    {{-- TAB 3: NILAI & SASARAN LAYANAN --}}
                    <div class="tab-pane fade" id="tujuan" role="tabpanel">
                        <p class="text-muted mb-4">Kelola 3 pilar nilai sasaran strategis yang tampil pada halaman Tentang Kami dan Beranda.</p>

                        {{-- Pilar 1 --}}
                        <div class="border rounded p-3 mb-3 bg-light">
                            <h6 class="fw-bold text-primary mb-2"><i class="las la-check-circle me-1"></i> Sasaran Layanan 1</h6>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Judul Sasaran 1</label>
                                <input type="text" name="tujuan_1_judul" class="form-control" value="{{ old('tujuan_1_judul', $settings['tujuan_1_judul'] ?? '') }}" required>
                            </div>
                            <div>
                                <label class="form-label fw-semibold">Uraian Sasaran 1</label>
                                <textarea name="tujuan_1_isi" class="form-control" rows="2" required>{{ old('tujuan_1_isi', $settings['tujuan_1_isi'] ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- Pilar 2 --}}
                        <div class="border rounded p-3 mb-3 bg-light">
                            <h6 class="fw-bold text-primary mb-2"><i class="las la-check-circle me-1"></i> Sasaran Layanan 2</h6>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Judul Sasaran 2</label>
                                <input type="text" name="tujuan_2_judul" class="form-control" value="{{ old('tujuan_2_judul', $settings['tujuan_2_judul'] ?? '') }}" required>
                            </div>
                            <div>
                                <label class="form-label fw-semibold">Uraian Sasaran 2</label>
                                <textarea name="tujuan_2_isi" class="form-control" rows="2" required>{{ old('tujuan_2_isi', $settings['tujuan_2_isi'] ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- Pilar 3 --}}
                        <div class="border rounded p-3 mb-3 bg-light">
                            <h6 class="fw-bold text-primary mb-2"><i class="las la-check-circle me-1"></i> Sasaran Layanan 3</h6>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Judul Sasaran 3</label>
                                <input type="text" name="tujuan_3_judul" class="form-control" value="{{ old('tujuan_3_judul', $settings['tujuan_3_judul'] ?? '') }}" required>
                            </div>
                            <div>
                                <label class="form-label fw-semibold">Uraian Sasaran 3</label>
                                <textarea name="tujuan_3_isi" class="form-control" rows="2" required>{{ old('tujuan_3_isi', $settings['tujuan_3_isi'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 4: KONTAK & JAM LAYANAN --}}
                    <div class="tab-pane fade" id="kontak" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Alamat Kantor Lengkap</label>
                            <textarea name="kontak_alamat" class="form-control" rows="2" required>{{ old('kontak_alamat', $settings['kontak_alamat'] ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-dark">Nomor Telepon / Call Center</label>
                                <input type="text" name="kontak_telepon" class="form-control" value="{{ old('kontak_telepon', $settings['kontak_telepon'] ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-dark">Alamat Email Resmi</label>
                                <input type="email" name="kontak_email" class="form-control" value="{{ old('kontak_email', $settings['kontak_email'] ?? '') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Jam Layanan Operasional</label>
                            <input type="text" name="kontak_jam_layanan" class="form-control" value="{{ old('kontak_jam_layanan', $settings['kontak_jam_layanan'] ?? '') }}" required>
                            <small class="text-muted">Contoh: Senin - Jumat: 08:00 - 16:00 WIB</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">URL Embed Google Maps</label>
                            <input type="text" name="kontak_maps_embed" class="form-control" value="{{ old('kontak_maps_embed', $settings['kontak_maps_embed'] ?? '') }}">
                            <small class="text-muted">Masukkan link `https://www.google.com/maps/embed?...` untuk peta interaktif di halaman Kontak.</small>
                        </div>
                    </div>

                    {{-- TAB 5: BANNER SKM (SURVEI KEPUASAN MASYARAKAT) --}}
                    <div class="tab-pane fade" id="skm" role="tabpanel">
                        <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                            <i class="las la-info-circle fs-4 me-2"></i>
                            <div>
                                Atur tampilan <strong>Banner Survei Kepuasan Masyarakat (SKM)</strong> yang muncul pada halaman Beranda portal publik SIFIT.
                            </div>
                        </div>

                        <div class="mb-4 p-3 rounded border bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark">Tampilkan Banner SKM di Beranda</div>
                                <small class="text-muted">Aktifkan untuk menampilkan banner ajakan survei kepuasan pada halaman depan website.</small>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input type="hidden" name="skm_aktif" value="0">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="skm_aktif"
                                    name="skm_aktif"
                                    value="1"
                                    style="width: 3em; height: 1.5em; cursor: pointer;"
                                    {{ old('skm_aktif', $settings['skm_aktif'] ?? '1') === '1' ? 'checked' : '' }}
                                >
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-bold text-dark">Label Badge</label>
                                <input type="text" name="skm_badge" class="form-control @error('skm_badge') is-invalid @enderror" value="{{ old('skm_badge', $settings['skm_badge'] ?? 'Survei Kepuasan Masyarakat (SKM)') }}" placeholder="Contoh: Survei Kepuasan Masyarakat (SKM)">
                                @error('skm_badge')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-7 mb-3">
                                <label class="form-label fw-bold text-dark">Judul Utama Banner</label>
                                <input type="text" name="skm_judul" class="form-control @error('skm_judul') is-invalid @enderror" value="{{ old('skm_judul', $settings['skm_judul'] ?? 'Nilai Kualitas Pelayanan Kami Melalui Survei Kepuasan Masyarakat') }}">
                                @error('skm_judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Deskripsi / Ajakan Singkat</label>
                            <textarea name="skm_deskripsi" class="form-control @error('skm_deskripsi') is-invalid @enderror" rows="3">{{ old('skm_deskripsi', $settings['skm_deskripsi'] ?? 'Partisipasi Anda dalam mengisi Survei Kepuasan Masyarakat (SKM) sangat berarti untuk peningkatan transparansi, kecepatan, dan mutu pelayanan kefarmasian Dinas Kesehatan Provinsi Riau.') }}</textarea>
                            @error('skm_deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold text-dark">Teks Tombol CTA</label>
                                <input type="text" name="skm_label_tombol" class="form-control @error('skm_label_tombol') is-invalid @enderror" value="{{ old('skm_label_tombol', $settings['skm_label_tombol'] ?? 'Isi Survei Kepuasan (SKM)') }}">
                                @error('skm_label_tombol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold text-dark">URL Tautan Survei SKM</label>
                                <input type="url" name="skm_link_url" class="form-control @error('skm_link_url') is-invalid @enderror" value="{{ old('skm_link_url', $settings['skm_link_url'] ?? '') }}" placeholder="https://forms.gle/... atau https://skm.riau.go.id/...">
                                @error('skm_link_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Link tujuan saat tombol diklik (Google Form, portal e-SKM, dll). Jika dikosongkan, tombol diarahkan ke halaman Kontak.</small>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3 bg-light">
                            <h6 class="fw-bold text-primary mb-3"><i class="las la-chart-bar me-1"></i> Informasi Indeks Kepuasan Masyarakat (Opsional)</h6>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Nilai IKM</label>
                                    <input type="text" name="skm_nilai_ikm" class="form-control @error('skm_nilai_ikm') is-invalid @enderror" value="{{ old('skm_nilai_ikm', $settings['skm_nilai_ikm'] ?? '90.50') }}" placeholder="Contoh: 90.50">
                                    @error('skm_nilai_ikm')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Predikat Mutu</label>
                                    <input type="text" name="skm_predikat" class="form-control @error('skm_predikat') is-invalid @enderror" value="{{ old('skm_predikat', $settings['skm_predikat'] ?? 'Sangat Baik') }}" placeholder="Contoh: Sangat Baik">
                                    @error('skm_predikat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label fw-semibold">Periode Penilaian</label>
                                    <input type="text" name="skm_periode" class="form-control @error('skm_periode') is-invalid @enderror" value="{{ old('skm_periode', $settings['skm_periode'] ?? 'Periode Tahun ' . date('Y')) }}" placeholder="Contoh: Semester I 2026">
                                    @error('skm_periode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <small class="text-muted">Kosongkan kolom Nilai IKM jika tidak ingin menampilkan kartu angka indeks di sisi kanan banner.</small>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-bold text-dark">Gambar Poster / QR Code SKM (Opsional)</label>
                            <input type="file" name="skm_gambar" class="form-control @error('skm_gambar') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                            @error('skm_gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format JPG, PNG, atau WEBP (maks. 2 MB). Jika diunggah, gambar/QR Code akan ditampilkan di sisi kanan banner.</small>

                            @if(!empty($settings['skm_gambar']))
                                <div class="mt-3 p-3 border rounded bg-white d-flex align-items-center gap-3 flex-wrap">
                                    <img src="{{ asset('storage/' . $settings['skm_gambar']) }}" alt="Preview Banner SKM" style="height: 84px; width: auto; border-radius: 8px; border: 1px solid #e2e8f0; object-fit: contain;">
                                    <div>
                                        <div class="small fw-semibold text-dark mb-1">Gambar SKM aktif saat ini</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="skm_hapus_gambar" value="1" id="skm_hapus_gambar">
                                            <label class="form-check-label text-danger small fw-semibold" for="skm_hapus_gambar">
                                                Hapus gambar saat menyimpan
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer bg-light border-top d-flex justify-content-between align-items-center">
                <span class="text-muted small"><i class="las la-info-circle"></i> Seluruh kolom di atas tersimpan otomatis ke database saat Anda menekan tombol simpan.</span>
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="las la-save me-1"></i> Simpan Perubahan Konten
                </button>
            </div>
        </form>
    </div>

    {{-- DAFTAR RESPONDEN SKM YANG MASUK --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="las la-users me-1 text-primary"></i> Daftar Responden Survei Kepuasan (SKM)
                </h5>
                <small class="text-muted">Menampilkan daftar responden yang memberikan penilaian kepuasan di halaman Beranda.</small>
            </div>
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                Total: {{ ($skmResponses ?? collect())->count() }} Data Terbaru
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Responden</th>
                            <th>Layanan Dinilai</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($skmResponses ?? collect()) as $item)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark">{{ $item->nama_responden }}</div>
                                    <small class="text-muted">{{ $item->instansi ?: 'Masyarakat Umum' }}</small>
                                </td>
                                <td>
                                    <span class="small">{{ $item->layanan_dinilai ?: '-' }}</span>
                                    <div><small class="text-muted">{{ $item->submitted_at ? $item->submitted_at->format('d/m/Y H:i') : '' }}</small></div>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">{{ $item->rating }} / 5</span>
                                </td>
                                <td style="max-width: 280px;">
                                    <span class="small text-muted">{{ $item->komentar ? \Illuminate\Support\Str::limit($item->komentar, 90) : '-' }}</span>
                                </td>
                                <td>
                                    @if($item->is_published)
                                        <span class="badge bg-success">Ditampilkan</span>
                                    @else
                                        <span class="badge bg-secondary">Disembunyikan</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <form action="{{ route('skm-responses.toggle', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ $item->is_published ? 'Sembunyikan' : 'Tampilkan' }}">
                                                <i class="las {{ $item->is_published ? 'la-eye-slash' : 'la-eye' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('skm-responses.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data responden SKM ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="las la-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada responden yang mengisi Survei Kepuasan Masyarakat (SKM).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const activeTab = "{{ session('active_tab', old('active_tab', 'profil')) }}";
        const triggerEl = document.getElementById(activeTab + '-tab');
        if (triggerEl) {
            const tab = new bootstrap.Tab(triggerEl);
            tab.show();
        } else {
            const firstTab = document.getElementById('profil-tab');
            if (firstTab) {
                const tab = new bootstrap.Tab(firstTab);
                tab.show();
            }
        }
    });
</script>
@endpush
@endsection
