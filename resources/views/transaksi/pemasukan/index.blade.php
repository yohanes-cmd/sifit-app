@php
    $currentUser = auth()->user();
    $isOpd = isset($isOpd) ? $isOpd : ($currentUser && $currentUser->isAdminOpd());
@endphp

@extends('layouts.app')
@section('title', ($isOpd ? 'Penerimaan Obat OPD' : 'Daftar Pemasukan') . ' - SIFIT')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">{{ $isOpd ? 'Pemasukan & Penerimaan Obat OPD' : 'Daftar Pemasukan (Pusat)' }}</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Daftar Pemasukan</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center d-flex gap-2">
                        @if($isOpd)
                            <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-2 d-flex align-items-center">
                                <i class="las la-hospital fs-5 me-1"></i> {{ auth()->user()->opdInstansi->nama_opd ?? auth()->user()->opd ?? 'OPD' }}
                            </span>
                        @else
                            @can('pemasukan-create')
                            <a href="{{ route('pemasukan.import-csv.form') }}" class="btn btn-outline-primary">
                                <i class="las la-file-csv me-1"></i> Import CSV
                            </a>
                            <a href="{{ route('pemasukan.create') }}" class="btn btn-primary">
                                <i class="las la-plus me-1"></i> Tambahkan Pemasukan
                            </a>
                            @endcan
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="mb-3">
                        <h5 class="fw-bold mb-1 text-primary">
                            <i class="las la-truck-loading me-1"></i> {{ $isOpd ? 'Daftar Barang Masuk dari Gudang Farmasi Pusat' : 'Daftar Pemasukan Barang Gudang Pusat' }}
                        </h5>
                        <p class="text-muted small mb-0">
                            {{ $isOpd ? 'Seluruh realisasi obat dari permohonan yang disetujui tercatat otomatis di sini sebagai pemasukan OPD.' : 'Kelola transaksi pemasukan obat & logistik dari pemasok beserta tanggal SBBK, tanggal diterima, batch, dan harga per pcs.' }}
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="las la-check-circle me-1 fs-5 align-middle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="las la-exclamation-circle me-1 fs-5 align-middle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Toolbar: Filter Gudang & Pencarian --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                        <div>
                            @if(!$isOpd)
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-outline-primary btn-sm dropdown-toggle px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1" type="button" id="dropdownGudang" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="las la-warehouse"></i>
                                        <span>{{ $selectedGudang ? ($gudangs->firstWhere('id', $selectedGudang)->nama_gudang ?? 'Semua Gudang') : 'Semua Gudang' }}</span>
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border-0 py-1" aria-labelledby="dropdownGudang">
                                        <li>
                                            <a class="dropdown-item {{ !$selectedGudang ? 'active fw-bold' : '' }}" href="{{ route('pemasukan.index', ['search' => request('search')]) }}">
                                                Semua Gudang
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        @foreach($gudangs as $gudang)
                                            <li>
                                                <a class="dropdown-item {{ $selectedGudang == $gudang->id ? 'active fw-bold' : '' }}" href="{{ route('pemasukan.index', ['gudang_id' => $gudang->id, 'search' => request('search')]) }}">
                                                    {{ $gudang->nama_gudang }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <div>
                            <form action="{{ route('pemasukan.index') }}" method="GET" class="d-inline-flex">
                                @if(!$isOpd && $selectedGudang)
                                    <input type="hidden" name="gudang_id" value="{{ $selectedGudang }}">
                                @endif
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control" placeholder="Cari nomor surat, pemasok, catatan..." value="{{ request('search') }}" style="min-width: 240px;">
                                    <button class="btn btn-primary" type="submit"><i class="las la-search"></i></button>
                                    @if(request()->hasAny(['search', 'gudang_id']))
                                        <a href="{{ route('pemasukan.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="las la-times"></i></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    @if(!$isOpd)
                    <form action="{{ route('pemasukan.bulk-delete') }}" method="POST" id="formBulkDelete" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data transaksi yang ditandai?');">
                        @csrf
                    @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        @if(!$isOpd)
                                        <th style="width: 40px;" class="text-center">
                                            <input type="checkbox" class="form-check-input" id="checkAll">
                                        </th>
                                        @endif
                                        <th style="width: 50px;" class="text-center">No</th>
                                        @if($isOpd)
                                            <th>Tanggal Penerimaan</th>
                                        @else
                                            <th>Tgl SBBK</th>
                                            <th>Tgl Diterima</th>
                                        @endif
                                        <th>Nomor Surat / SBBK</th>
                                        @if($isOpd)
                                            <th>Sumber Pengirim</th>
                                            <th>Acuan Permohonan</th>
                                        @else
                                            <th>Pemasok / Sumber</th>
                                            <th>Gudang Penerima</th>
                                        @endif
                                        <th class="text-center">Total Item</th>
                                        @if(!$isOpd)
                                            <th class="text-end">Total Harga (Rp)</th>
                                        @endif
                                        <th>Catatan</th>
                                        <th style="width: 130px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $item)
                                    <tr>
                                        @if(!$isOpd)
                                        <td class="text-center">
                                            <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="form-check-input check-item">
                                        </td>
                                        @endif
                                        <td class="text-center">{{ $loop->iteration + ($transaksis->currentPage() - 1) * $transaksis->perPage() }}</td>
                                        @if($isOpd)
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                        @else
                                            <td>{{ \Carbon\Carbon::parse($item->tgl_sbbk ?? $item->tanggal)->format('d/m/Y') }}</td>
                                            <td class="fw-semibold text-primary">{{ \Carbon\Carbon::parse($item->tgl_diterima ?? $item->tanggal)->format('d/m/Y') }}</td>
                                        @endif
                                        <td>
                                            <a href="{{ route('pemasukan.show', $item->id) }}" class="fw-bold text-primary text-decoration-none">
                                                {{ $item->nomor_surat }}
                                            </a>
                                        </td>

                                        @if($isOpd)
                                            <td>
                                                <span class="badge bg-secondary-subtle text-secondary">
                                                    <i class="las la-warehouse me-1"></i>{{ $item->gudangAsal->nama_gudang ?? 'Gudang Farmasi Pusat' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($item->permohonan)
                                                    <a href="{{ route('permohonan.show', $item->permohonan_id) }}" class="badge bg-info-subtle text-info text-decoration-none">
                                                        <i class="las la-file-alt me-1"></i>{{ $item->permohonan->nomor_permohonan }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">Penyaluran Reguler</span>
                                                @endif
                                            </td>
                                        @else
                                            <td>
                                                @if($item->pemasok)
                                                    <span class="badge bg-info-subtle text-info">
                                                        <i class="las la-building me-1"></i>{{ $item->pemasok->nama_pemasok }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="las la-warehouse me-1"></i>{{ $item->gudangTujuan->nama_gudang ?? '-' }}
                                                </span>
                                            </td>
                                        @endif

                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2">{{ $item->detail_transaksis_count ?? $item->detailTransaksis->count() }} Jenis</span>
                                        </td>
                                        @if(!$isOpd)
                                            <td class="text-end fw-bold text-success">
                                                Rp {{ number_format($item->subtotal_items, 0, ',', '.') }}
                                            </td>
                                        @endif
                                        <td><span class="text-muted small">{{ Str::limit($item->catatan ?? '-', 35) }}</span></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('pemasukan.show', $item->id) }}" class="btn btn-outline-primary" title="Lihat Detail Penerimaan">
                                                    <i class="las la-eye"></i> Detail
                                                </a>
                                                @if($isOpd)
                                                    <a href="{{ route('pengeluaran.show', $item->id) }}" target="_blank" class="btn btn-outline-secondary" title="Cetak Dokumen SBBK / Bukti Terima">
                                                        <i class="las la-print"></i>
                                                    </a>
                                                @else
                                                    @can('pemasukan-delete')
                                                    <button type="button" class="btn btn-outline-danger" title="Hapus" onclick="deleteSingle('{{ route('pemasukan.destroy', $item->id) }}')">
                                                        <i class="las la-trash"></i>
                                                    </button>
                                                    @endcan
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ $isOpd ? 8 : 11 }}" class="text-center py-5 text-muted">
                                            <i class="las la-truck-loading la-3x d-block mb-2 text-secondary"></i>
                                            Belum ada data barang masuk / pemasukan obat.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    @if(!$isOpd)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top">
                            <button type="submit" class="btn btn-outline-danger btn-sm" id="btnBulkDelete" disabled>
                                <i class="las la-trash me-1"></i> Hapus Terpilih
                            </button>
                            {{ $transaksis->links('pagination::bootstrap-5') }}
                        </div>
                    </form>
                    @else
                        <div class="d-flex justify-content-end mt-3 pt-2 border-top">
                            {{ $transaksis->links('pagination::bootstrap-5') }}
                        </div>
                    @endif

                    <!-- Hidden single delete form -->
                    <form id="formSingleDelete" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#checkAll').change(function() {
        $('.check-item').prop('checked', $(this).prop('checked'));
        updateBulkDeleteButton();
    });

    $('body').on('change', '.check-item', function() {
        updateBulkDeleteButton();
    });

    function updateBulkDeleteButton() {
        var count = $('.check-item:checked').length;
        if (count > 0) {
            $('#btnBulkDelete').prop('disabled', false).html('<i class="las la-trash me-1"></i> Hapus Terpilih (' + count + ')');
        } else {
            $('#btnBulkDelete').prop('disabled', true).html('<i class="las la-trash me-1"></i> Hapus Terpilih');
        }
    }

    function deleteSingle(url) {
        if (confirm('Apakah Anda yakin ingin menghapus transaksi pemasukan ini?')) {
            const form = document.getElementById('formSingleDelete');
            form.action = url;
            form.submit();
        }
    }
</script>
@endpush
