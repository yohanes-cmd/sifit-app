@extends('layouts.app')
@section('title', 'Tambahkan Pemasukan - SIFIT')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Tambahkan Pemasukan (Pusat)</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pemasukan.index') }}">Daftar Pemasukan</a></li>
                            <li class="breadcrumb-item active">Tambahkan Pemasukan</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('pemasukan.index') }}" class="btn btn-outline-secondary">
                            <i class="las la-arrow-left me-1"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-primary">
                        <i class="las la-truck-loading me-1"></i> Form Transaksi Pemasukan Barang
                    </h5>
                    <small class="text-muted">Masukkan tanggal SBBK, tanggal diterima, nomor batch/lot, serta harga per pcs per batch. Bagian bertanda <span class="text-danger">*</span> TIDAK BOLEH kosong.</small>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="las la-exclamation-circle me-1 fs-5 align-middle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('pemasukan.store') }}" method="POST" id="formPemasukan">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Tanggal SBBK / Surat <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tgl_sbbk" value="{{ old('tgl_sbbk', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Tanggal Diterima <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tgl_diterima" value="{{ old('tgl_diterima', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Nomor Surat / SBBK <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomor_surat" value="{{ old('nomor_surat') }}" placeholder="Contoh: 442/UPT-INSKER/2026" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gudang Penerima <span class="text-danger">*</span></label>
                                <select class="form-select" name="gudang_tujuan_id" required>
                                    <option value="">-- Pilih Gudang --</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ old('gudang_tujuan_id') == $gudang->id ? 'selected' : '' }}>{{ $gudang->nama_gudang }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Sumber / Pemasok</label>
                                <select class="form-select" name="pemasok_id">
                                    <option value="">-- Pilih Pemasok / Sumber --</option>
                                    @foreach($pemasoks as $pemasok)
                                        <option value="{{ $pemasok->id }}" {{ old('pemasok_id') == $pemasok->id ? 'selected' : '' }}>{{ $pemasok->nama_pemasok }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea class="form-control" name="catatan" rows="2" placeholder="Catatan opsional mengenai pemasukan barang ini...">{{ old('catatan') }}</textarea>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="las la-boxes me-2 text-primary"></i>Item Pada Persediaan (Per Batch &amp; Harga Per Pcs)</h5>
                                <small class="text-muted">Setiap nomor batch/lot memiliki harga satuan terkecil (per pcs) masing-masing. Beda batch bisa beda harga.</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" onclick="addItemRow()">
                                <i class="las la-plus me-1"></i> Tambah Item
                            </button>
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-bordered table-hover align-top mb-0" id="tableItems">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 230px;">Nama Obat / Logistik <span class="text-danger">*</span></th>
                                        <th style="min-width: 145px;">No. Batch / Lot <span class="text-danger">*</span></th>
                                        <th style="min-width: 140px;">Tgl Kadaluarsa <span class="text-danger">*</span></th>
                                        <th style="width: 90px;" class="text-center">Satuan</th>
                                        <th style="min-width: 100px;">Jumlah <span class="text-danger">*</span></th>
                                        <th style="min-width: 165px;">Harga / Pcs (Rp) <span class="text-danger">*</span></th>
                                        <th style="min-width: 145px;" class="text-end">Total Harga (Rp)</th>
                                        <th style="width: 56px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="itemContainer">
                                    <!-- Dynamic rows inserted via JavaScript -->
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="4" class="text-end fw-bold align-middle">Total Keseluruhan Pemasukan:</th>
                                        <th class="text-center fw-bold text-dark align-middle" id="displayTotalQty">0</th>
                                        <th class="text-end small text-muted align-middle">Grand Total:</th>
                                        <th class="text-end fw-bold text-primary fs-6 align-middle" id="displayGrandTotal">Rp 0</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('pemasukan.index') }}" class="btn btn-outline-secondary px-3">
                                <i class="las la-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="las la-save me-1"></i> Simpan Pemasukan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<template id="rowTemplate">
    <tr class="item-row">
        <td>
            <select class="form-select select-obat" name="items[{INDEX}][master_obat_id]" required onchange="onSelectObat(this)">
                <option value="">-- Pilih Barang --</option>
                @foreach($masterObats as $obat)
                    <option value="{{ $obat->id }}"
                            data-kategori="{{ $obat->kategori }}"
                            data-batch="{{ $obat->no_batch ?: $obat->kode_kemkes }}"
                            data-satuan="{{ $obat->satuan ?? 'Pcs' }}">
                        [{{ $obat->kategori == 'Logistik' ? 'Logistik' : 'Obat' }}] {{ $obat->nama_obat }} ({{ $obat->kode_obat }}) - {{ $obat->satuan ?? 'Pcs' }}
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="text" class="form-control input-batch" name="items[{INDEX}][no_batch]" placeholder="Contoh: BATCH-001" required>
        </td>
        <td>
            <input type="date" class="form-control input-exp" name="items[{INDEX}][exp_date]" required>
        </td>
        <td>
            <input type="text" class="form-control bg-light text-center input-satuan" readonly value="-">
        </td>
        <td>
            <input type="number" class="form-control input-jumlah" name="items[{INDEX}][jumlah]" min="1" placeholder="Qty" required oninput="recalculateRow(this)">
        </td>
        <td>
            <div class="input-group">
                <span class="input-group-text px-2">Rp</span>
                <input type="number" class="form-control input-harga" name="items[{INDEX}][harga_satuan]" min="0" step="0.01" placeholder="0" required oninput="recalculateRow(this)">
            </div>
            <div class="small text-muted mt-1 harga-unit-hint" style="font-size: 11px;"></div>
        </td>
        <td>
            <input type="text" class="form-control bg-light text-end fw-semibold input-subtotal" readonly value="Rp 0">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row mt-1" onclick="removeItemRow(this)" title="Hapus Baris">
                <i class="las la-trash"></i>
            </button>
        </td>
    </tr>
</template>

@endsection

@push('scripts')
<script>
    let itemIndex = 0;
    const oldItems = @json(old('items', []));

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function onSelectObat(selectElem) {
        const row = selectElem.closest('tr');
        const selectedOption = selectElem.options[selectElem.selectedIndex];
        const satuanInput = row.querySelector('.input-satuan');
        const batchInput = row.querySelector('.input-batch');

        if (selectedOption && selectedOption.value) {
            const batchDefault = selectedOption.getAttribute('data-batch');
            const satuan = selectedOption.getAttribute('data-satuan') || 'Pcs';

            if (satuanInput) satuanInput.value = satuan;

            if (batchDefault && batchInput) {
                if (!batchInput.value || batchInput.dataset.autoSync === 'true') {
                    batchInput.value = batchDefault;
                    batchInput.dataset.autoSync = 'true';
                }
            }
            recalculateRow(row.querySelector('.input-harga'));
        } else {
            if (satuanInput) satuanInput.value = '-';
        }
    }

    function recalculateRow(elem) {
        if (!elem) return;
        const row = elem.closest('tr');
        const qty = parseFloat(row.querySelector('.input-jumlah')?.value) || 0;
        const harga = parseFloat(row.querySelector('.input-harga')?.value) || 0;
        const satuan = row.querySelector('.input-satuan')?.value || 'Pcs';
        const subtotal = qty * harga;

        const subtotalInput = row.querySelector('.input-subtotal');
        if (subtotalInput) {
            subtotalInput.value = formatRupiah(subtotal);
        }

        const hint = row.querySelector('.harga-unit-hint');
        if (hint) {
            hint.textContent = harga > 0 ? `${formatRupiah(harga)} / ${satuan}` : 'Harga satuan terkecil';
        }

        recalculateGrandTotal();
    }

    function recalculateGrandTotal() {
        let totalQty = 0;
        let grandTotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.input-jumlah')?.value) || 0;
            const harga = parseFloat(row.querySelector('.input-harga')?.value) || 0;
            totalQty += qty;
            grandTotal += (qty * harga);
        });

        const totalQtyEl = document.getElementById('displayTotalQty');
        const grandTotalEl = document.getElementById('displayGrandTotal');
        if (totalQtyEl) totalQtyEl.textContent = totalQty.toLocaleString('id-ID');
        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(grandTotal);
    }

    function addItemRow(preset = null) {
        const template = document.getElementById('rowTemplate').innerHTML;
        const newRowHtml = template.replace(/{INDEX}/g, itemIndex);
        const container = document.getElementById('itemContainer');
        container.insertAdjacentHTML('beforeend', newRowHtml);
        const newRow = container.lastElementChild;

        const batchInput = newRow.querySelector('.input-batch');
        if (batchInput) {
            batchInput.addEventListener('input', function () {
                this.dataset.autoSync = 'false';
            });
        }

        if (preset) {
            const selectObat = newRow.querySelector('.select-obat');
            if (selectObat && preset.master_obat_id) {
                selectObat.value = preset.master_obat_id;
                onSelectObat(selectObat);
            }
            if (batchInput && preset.no_batch !== undefined) {
                batchInput.value = preset.no_batch;
                batchInput.dataset.autoSync = 'false';
            }
            const expInput = newRow.querySelector('.input-exp');
            if (expInput && preset.exp_date) expInput.value = preset.exp_date;
            const qtyInput = newRow.querySelector('.input-jumlah');
            if (qtyInput && preset.jumlah) qtyInput.value = preset.jumlah;
            const hargaInput = newRow.querySelector('.input-harga');
            if (hargaInput && preset.harga_satuan !== undefined) hargaInput.value = preset.harga_satuan;
            recalculateRow(hargaInput);
        } else {
            recalculateRow(newRow.querySelector('.input-harga'));
        }

        itemIndex++;
        updateRemoveButtons();
        recalculateGrandTotal();
    }

    function removeItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
            updateRemoveButtons();
            recalculateGrandTotal();
        } else {
            alert('Minimal 1 item barang harus diisi.');
        }
    }

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            const btn = row.querySelector('.btn-remove-row');
            if (rows.length === 1) {
                btn.setAttribute('disabled', 'disabled');
            } else {
                btn.removeAttribute('disabled');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (Array.isArray(oldItems) && oldItems.length > 0) {
            oldItems.forEach(item => addItemRow(item));
        } else {
            addItemRow();
        }
    });
</script>
@endpush
