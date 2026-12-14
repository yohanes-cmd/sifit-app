@extends('layouts.app')
@section('title', 'Detail Penerimaan Barang - SIFIT')

@push('css')
<style>
    @media print {
        .page-title-box, .navbar, .left-sidenav, .sidebar, .btn, .breadcrumb, footer, .d-print-none {
            display: none !important;
        }
        body, .page-content, .container-fluid {
            background-color: #fff !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #333 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row d-print-none">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Detail Penerimaan / Pemasukan Barang</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pemasukan.index') }}">Daftar Pemasukan</a></li>
                            <li class="breadcrumb-item active">{{ $transaksi->nomor_surat }}</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center d-flex gap-2">
                        <a href="{{ route('pemasukan.index') }}" class="btn btn-outline-secondary">
                            <i class="las la-arrow-left me-1"></i> Kembali ke Daftar
                        </a>
                        @if($isOpd)
                            <a href="{{ route('pengeluaran.show', $transaksi->id) }}" target="_blank" class="btn btn-primary">
                                <i class="las la-print me-1"></i> Cetak Dokumen SBBK
                            </a>
                        @else
                            <button type="button" onclick="window.print()" class="btn btn-primary">
                                <i class="las la-print me-1"></i> Cetak Bukti Pemasukan
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-print-none" role="alert">
            <i class="las la-check-circle me-1 fs-5 align-middle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-0 fw-bold text-primary">
                            <i class="las la-file-invoice me-1"></i> BUKTI PEMASUKAN BARANG
                        </h4>
                        <span class="text-muted small">Nomor Surat / SBBK: <strong>{{ $transaksi->nomor_surat }}</strong></span>
                        @if($transaksi->permohonan)
                            <div class="small text-muted mt-1">Realisasi dari Permohonan: <strong>{{ $transaksi->permohonan->nomor_permohonan }}</strong></div>
                        @endif
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
                        <i class="las la-check-circle me-1"></i> Telah Diterima
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4 bg-light p-3 rounded mx-0">
                        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                            <div class="text-muted small">Tanggal SBBK</div>
                            <div class="fw-bold">
                                {{ $transaksi->tgl_sbbk ? \Carbon\Carbon::parse($transaksi->tgl_sbbk)->translatedFormat('d F Y') : \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d F Y') }}
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                            <div class="text-muted small">Tanggal Diterima</div>
                            <div class="fw-bold text-primary">
                                {{ $transaksi->tgl_diterima ? \Carbon\Carbon::parse($transaksi->tgl_diterima)->translatedFormat('d F Y') : \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d F Y') }}
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                            <div class="text-muted small">Sumber / Pemasok</div>
                            <div class="fw-bold text-primary">
                                <i class="las la-warehouse me-1"></i>{{ $transaksi->gudangAsal->nama_gudang ?? ($transaksi->pemasok->nama_pemasok ?? 'Gudang Farmasi Pusat') }}
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                            <div class="text-muted small">Lokasi / Instansi Penerima</div>
                            <div class="fw-bold text-success">
                                <i class="las la-hospital me-1"></i>{{ $transaksi->instansi->nama_opd ?? ($transaksi->gudangTujuan->nama_gudang ?? '-') }}
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-6">
                            <div class="text-muted small">Petugas Pencatat</div>
                            <div class="fw-bold">{{ $transaksi->user->name ?? '-' }}</div>
                        </div>
                    </div>

                    @if($transaksi->catatan)
                    <div class="alert alert-light border mb-4">
                        <span class="fw-bold"><i class="las la-sticky-note me-1 text-primary"></i>Catatan:</span> {{ $transaksi->catatan }}
                    </div>
                    @endif

                    <h5 class="fw-bold text-dark mb-3"><i class="las la-boxes text-primary me-1"></i> Rincian Item Obat / Logistik yang Diterima</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 45px;" class="text-center">No</th>
                                    <th>Kode</th>
                                    <th>Nama Obat / Logistik</th>
                                    <th>Satuan Terkecil</th>
                                    <th>No. Batch / No. Lot</th>
                                    <th>Expired Date</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Harga Satuan Terkecil (Rp)</th>
                                    <th class="text-end">Total Harga (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksi->detailTransaksis as $detail)
                                    @php
                                        $hargaSatuan = (float) ($detail->harga_satuan ?? 0);
                                        $rowTotal = $detail->jumlah * $hargaSatuan;
                                        $satuan = $detail->masterObat->satuan ?? 'Pcs';
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $detail->masterObat->kode_obat ?? '-' }}</span></td>
                                        <td class="fw-semibold text-dark">
                                            {{ $detail->masterObat->nama_obat ?? '-' }}
                                            @if($detail->masterObat)
                                                <span class="badge bg-{{ $detail->masterObat->kategori === 'Logistik' ? 'info' : 'primary' }}-subtle text-{{ $detail->masterObat->kategori === 'Logistik' ? 'info' : 'primary' }} ms-1" style="font-size: 10px;">
                                                    {{ $detail->masterObat->kategori }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $satuan }}</td>
                                        <td>
                                            <code>{{ $detail->no_batch ?: '-' }}</code>
                                            @if($detail->masterObat && $detail->masterObat->kategori === 'Logistik' && $detail->masterObat->kode_kemkes)
                                                <div class="text-muted small" style="font-size: 11px;"><i class="las la-tag me-1"></i>Kemkes: {{ $detail->masterObat->kode_kemkes }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($detail->exp_date)
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                                    {{ \Carbon\Carbon::parse($detail->exp_date)->format('d/m/Y') }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                            <div class="text-muted" style="font-size: 10.5px;">per {{ $satuan }}</div>
                                        </td>
                                        <td class="text-end fw-bold text-success">Rp {{ number_format($rowTotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">Tidak ada detail item pada transaksi ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="6" class="text-end fw-bold">Total Kuantitas &amp; Total Nilai Pemasukan:</th>
                                    <th class="text-end fw-bold text-primary fs-6">
                                        {{ number_format($transaksi->detailTransaksis->sum('jumlah'), 0, ',', '.') }}
                                    </th>
                                    <th class="text-end text-muted small">Grand Total:</th>
                                    <th class="text-end fw-bold text-success fs-5">
                                        Rp {{ number_format($transaksi->subtotal_items, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
