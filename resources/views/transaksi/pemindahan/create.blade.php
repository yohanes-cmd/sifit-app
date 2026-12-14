@extends('layouts.app')
@section('title', 'Tambah Pemindahan - SIFIT')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Transaksi Pemindahan Antar Gudang</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pemindahan.index') }}">Pemindahan Barang</a></li>
                            <li class="breadcrumb-item active">Tambah Pemindahan</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('pemindahan.index') }}" class="btn btn-outline-secondary">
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
                    <h5 class="card-title mb-0 fw-bold text-primary">Form Surat Pemindahan Barang (Pusat)</h5>
                    <small class="text-muted">Pilih Gudang Asal untuk memuat stok &amp; nomor batch/lot beserta harga satuan dari pemasukan.</small>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('pemindahan.store') }}" method="POST" id="formPemindahan">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Transfer <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nomor Surat Pemindahan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomor_surat" value="{{ old('nomor_surat') }}" placeholder="Contoh: TR-2026-001" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Dari Gudang (Asal) <span class="text-danger">*</span></label>
                                <select class="form-select" name="gudang_asal_id" id="gudang_asal_id" required onchange="handleGudangAsalChange()">
                                    <option value="">-- Pilih Gudang Sumber --</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ old('gudang_asal_id') == $gudang->id ? 'selected' : '' }}>{{ $gudang->nama_gudang }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Ke Gudang (Tujuan) <span class="text-danger">*</span></label>
                                <select class="form-select" name="gudang_tujuan_id" id="gudang_tujuan_id" required>
                                    <option value="">-- Pilih Gudang Penerima --</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ old('gudang_tujuan_id') == $gudang->id ? 'selected' : '' }}>{{ $gudang->nama_gudang }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan / Keterangan</label>
                            <textarea class="form-control" name="catatan" rows="2" placeholder="Catatan opsional mengenai surat pemindahan ini...">{{ old('catatan') }}</textarea>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="las la-boxes me-2 text-primary"></i>Daftar Item Barang Dipindahkan</h5>
                                <small class="text-muted">Harga per pcs otomatis mengikuti harga batch dari pemasukan di gudang asal.</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" id="btnTambahItem" onclick="addItemRow()">
                                <i class="las la-plus me-1"></i> Tambah Item
                            </button>
                        </div>

                        <div id="gudangNotice" class="alert alert-warning d-flex align-items-center py-2 mb-3" style="display: none;">
                            <i class="las la-info-circle fs-4 me-2"></i>
                            <div>Silakan pilih <strong>Dari Gudang (Asal)</strong> terlebih dahulu untuk memuat stok dan harga per batch.</div>
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-bordered table-hover align-top mb-0" id="tableItems">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 230px;">Pilih Obat / Logistik <span class="text-danger">*</span></th>
                                        <th style="min-width: 195px;">No. Batch / Lot &amp; Exp <span class="text-danger">*</span></th>
                                        <th style="width: 90px;" class="text-center">Satuan</th>
                                        <th style="min-width: 110px;">Jumlah (Qty) <span class="text-danger">*</span></th>
                                        <th style="min-width: 155px;">Harga / Pcs (Rp)</th>
                                        <th style="min-width: 140px;" class="text-end">Total Harga (Rp)</th>
                                        <th style="width: 56px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="itemContainer">
                                    <!-- Dynamic rows will be inserted here -->
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end fw-bold align-middle">Total Barang Dipindahkan:</th>
                                        <th class="text-center fw-bold text-dark align-middle" id="displayTotalQty">0</th>
                                        <th class="text-end text-muted small align-middle">Grand Total:</th>
                                        <th class="text-end fw-bold text-primary fs-6 align-middle" id="displayGrandTotal">Rp 0</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('pemindahan.index') }}" class="btn btn-outline-secondary px-3">
                                <i class="las la-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold" id="btnSubmit">
                                <i class="las la-save me-1"></i> Simpan Transaksi Pemindahan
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
            <select class="form-select select-obat" name="items[{INDEX}][master_obat_id]" required onchange="onObatSelect(this)">
                <option value="">-- Pilih Obat / Logistik --</option>
            </select>
        </td>
        <td>
            <select class="form-select select-batch" name="items[{INDEX}][no_batch]" required onchange="onBatchSelect(this)">
                <option value="">-- Pilih Batch / Lot --</option>
            </select>
            <div class="small mt-1 batch-info-text"></div>
        </td>
        <td>
            <input type="text" class="form-control bg-light text-center input-satuan" readonly value="-">
        </td>
        <td>
            <input type="number" class="form-control input-jumlah" name="items[{INDEX}][jumlah]" min="1" placeholder="Qty" required oninput="onJumlahChange(this)">
            <div class="stock-feedback small text-muted mt-1"></div>
        </td>
        <td>
            <div class="input-group">
                <span class="input-group-text px-2">Rp</span>
                <input type="text" class="form-control bg-light text-end input-harga-display" readonly value="0">
            </div>
            <input type="hidden" class="input-harga-raw" value="0">
            <div class="small text-muted mt-1" style="font-size: 11px;">Otomatis per batch</div>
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
    let currentGudangStocks = [];
    const oldItems = @json(old('items', []));

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function checkGudangNotice() {
        const gudangId = document.getElementById('gudang_asal_id').value;
        const notice = document.getElementById('gudangNotice');
        const btnTambah = document.getElementById('btnTambahItem');

        if (!gudangId) {
            if (notice) notice.style.display = 'flex';
            if (btnTambah) btnTambah.disabled = true;
        } else {
            if (notice) notice.style.display = 'none';
            if (btnTambah) btnTambah.disabled = false;
        }
    }

    function handleGudangAsalChange(isInitialLoad = false) {
        const gudangId = document.getElementById('gudang_asal_id').value;
        const container = document.getElementById('itemContainer');
        checkGudangNotice();

        if (!gudangId) {
            currentGudangStocks = [];
            container.innerHTML = '';
            recalculateGrandTotal();
            return;
        }

        if (!isInitialLoad && container.querySelectorAll('.item-row').length > 0) {
            container.innerHTML = '';
            itemIndex = 0;
        }

        const btnSubmit = document.getElementById('btnSubmit');
        if (btnSubmit) btnSubmit.disabled = true;

        fetch(`/pengeluaran/stok-by-gudang/${gudangId}`)
            .then(res => res.json())
            .then(data => {
                currentGudangStocks = data.stocks || [];
                if (btnSubmit) btnSubmit.disabled = false;

                if (isInitialLoad && Array.isArray(oldItems) && oldItems.length > 0) {
                    oldItems.forEach(item => addItemRow(item));
                } else if (container.querySelectorAll('.item-row').length === 0) {
                    addItemRow();
                } else {
                    container.querySelectorAll('.item-row').forEach(row => populateObatSelect(row));
                }
            })
            .catch(err => {
                console.error('Gagal memuat stok gudang asal:', err);
                if (btnSubmit) btnSubmit.disabled = false;
                alert('Gagal memuat data stok dari gudang asal. Silakan coba lagi.');
            });
    }

    function populateObatSelect(row, selectedObatId = '') {
        const selectObat = row.querySelector('.select-obat');
        if (!selectObat) return;

        const uniqueObats = [];
        const seenIds = new Set();

        currentGudangStocks.forEach(s => {
            if (!seenIds.has(s.master_obat_id)) {
                seenIds.add(s.master_obat_id);
                const totalStok = currentGudangStocks
                    .filter(item => item.master_obat_id === s.master_obat_id)
                    .reduce((acc, item) => acc + item.jumlah, 0);

                uniqueObats.push({
                    id: s.master_obat_id,
                    nama: s.nama_obat,
                    kode: s.kode_obat,
                    kategori: s.kategori,
                    satuan: s.satuan,
                    totalStok: totalStok
                });
            }
        });

        uniqueObats.sort((a, b) => a.nama.localeCompare(b.nama));

        let options = '<option value="">-- Pilih Obat / Logistik --</option>';
        uniqueObats.forEach(obat => {
            const isSelected = String(obat.id) === String(selectedObatId) ? 'selected' : '';
            options += `<option value="${obat.id}" ${isSelected}>[${obat.kategori}] ${obat.nama} (${obat.kode}) - Stok: ${obat.totalStok} ${obat.satuan}</option>`;
        });

        if (uniqueObats.length === 0) {
            options = '<option value="">(Tidak ada stok di gudang asal)</option>';
        }

        selectObat.innerHTML = options;
    }

    function onObatSelect(selectElem, preselectedBatch = '') {
        const row = selectElem.closest('tr');
        const obatId = selectElem.value;
        const selectBatch = row.querySelector('.select-batch');
        const inputSatuan = row.querySelector('.input-satuan');
        const hargaRaw = row.querySelector('.input-harga-raw');
        const hargaDisplay = row.querySelector('.input-harga-display');
        const inputJumlah = row.querySelector('.input-jumlah');
        const batchInfoText = row.querySelector('.batch-info-text');
        const stockFeedback = row.querySelector('.stock-feedback');

        if (!obatId) {
            selectBatch.innerHTML = '<option value="">-- Pilih Batch / Lot --</option>';
            if (inputSatuan) inputSatuan.value = '-';
            if (hargaRaw) hargaRaw.value = '0';
            if (hargaDisplay) hargaDisplay.value = '0';
            if (inputJumlah) {
                inputJumlah.value = '';
                inputJumlah.removeAttribute('max');
            }
            if (batchInfoText) batchInfoText.innerHTML = '';
            if (stockFeedback) stockFeedback.innerHTML = '';
            updateRowSubtotal(row);
            recalculateGrandTotal();
            return;
        }

        const batches = currentGudangStocks.filter(s => String(s.master_obat_id) === String(obatId));
        let batchOptions = '<option value="">-- Pilih Nomor Batch / Lot --</option>';
        batches.forEach(b => {
            const isSelected = (preselectedBatch && b.no_batch === preselectedBatch) ? 'selected' : '';
            batchOptions += `<option value="${b.no_batch}" data-exp="${b.exp_date_formatted || '-'}" data-stok="${b.jumlah}" data-harga="${b.harga_satuan || 0}" data-satuan="${b.satuan}" ${isSelected}>
                ${b.no_batch} | Exp: ${b.exp_date_formatted || '-'} | Sisa: ${b.jumlah} ${b.satuan}
            </option>`;
        });

        selectBatch.innerHTML = batchOptions;

        if (batches.length === 1 && !preselectedBatch) {
            selectBatch.selectedIndex = 1;
            onBatchSelect(selectBatch);
        } else if (preselectedBatch) {
            onBatchSelect(selectBatch);
        } else {
            if (inputSatuan) inputSatuan.value = batches[0]?.satuan || '-';
            if (hargaRaw) hargaRaw.value = '0';
            if (hargaDisplay) hargaDisplay.value = '0';
            if (batchInfoText) batchInfoText.innerHTML = '';
            if (stockFeedback) stockFeedback.innerHTML = '';
        }

        updateRowSubtotal(row);
        recalculateGrandTotal();
    }

    function onBatchSelect(selectElem) {
        const row = selectElem.closest('tr');
        const selectedOption = selectElem.options[selectElem.selectedIndex];
        const inputSatuan = row.querySelector('.input-satuan');
        const hargaRaw = row.querySelector('.input-harga-raw');
        const hargaDisplay = row.querySelector('.input-harga-display');
        const inputJumlah = row.querySelector('.input-jumlah');
        const batchInfoText = row.querySelector('.batch-info-text');
        const stockFeedback = row.querySelector('.stock-feedback');

        if (!selectElem.value) {
            if (batchInfoText) batchInfoText.innerHTML = '';
            if (stockFeedback) stockFeedback.innerHTML = '';
            if (hargaRaw) hargaRaw.value = '0';
            if (hargaDisplay) hargaDisplay.value = '0';
            if (inputJumlah) inputJumlah.removeAttribute('max');
            updateRowSubtotal(row);
            recalculateGrandTotal();
            return;
        }

        const exp = selectedOption.getAttribute('data-exp') || '-';
        const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
        const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
        const satuan = selectedOption.getAttribute('data-satuan') || 'Pcs';

        if (inputSatuan) inputSatuan.value = satuan;
        if (hargaRaw) hargaRaw.value = harga;
        if (hargaDisplay) hargaDisplay.value = Number(harga).toLocaleString('id-ID');

        if (inputJumlah) {
            inputJumlah.setAttribute('max', stok);
            if (parseInt(inputJumlah.value) > stok) {
                inputJumlah.value = stok;
            }
        }

        if (batchInfoText) {
            batchInfoText.innerHTML = `<span class="badge bg-light text-dark border">Exp: ${exp}</span>`;
        }

        if (stockFeedback) {
            stockFeedback.innerHTML = `<span class="badge bg-info-subtle text-info fw-semibold">Tersedia: ${stok} ${satuan}</span>`;
        }

        onJumlahChange(inputJumlah);
    }

    function onJumlahChange(inputElem) {
        if (!inputElem) return;
        const row = inputElem.closest('tr');
        const maxStok = parseInt(inputElem.getAttribute('max')) || 0;
        const currentQty = parseInt(inputElem.value) || 0;
        const stockFeedback = row.querySelector('.stock-feedback');

        if (maxStok > 0 && currentQty > maxStok) {
            inputElem.classList.add('is-invalid');
            if (stockFeedback) {
                stockFeedback.innerHTML = `<span class="badge bg-danger text-white">Melebihi stok! Maks: ${maxStok}</span>`;
            }
        } else {
            inputElem.classList.remove('is-invalid');
            if (stockFeedback && maxStok > 0) {
                stockFeedback.innerHTML = `<span class="badge bg-info-subtle text-info fw-semibold">Sisa: ${maxStok - currentQty}</span>`;
            }
        }

        updateRowSubtotal(row);
        recalculateGrandTotal();
    }

    function updateRowSubtotal(row) {
        const qty = parseFloat(row.querySelector('.input-jumlah')?.value) || 0;
        const harga = parseFloat(row.querySelector('.input-harga-raw')?.value) || 0;
        const subtotalElem = row.querySelector('.input-subtotal');
        if (subtotalElem) {
            subtotalElem.value = formatRupiah(qty * harga);
        }
    }

    function recalculateGrandTotal() {
        let totalQty = 0;
        let grandTotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.input-jumlah')?.value) || 0;
            const harga = parseFloat(row.querySelector('.input-harga-raw')?.value) || 0;
            totalQty += qty;
            grandTotal += (qty * harga);
        });

        const totalQtyEl = document.getElementById('displayTotalQty');
        const grandTotalEl = document.getElementById('displayGrandTotal');
        if (totalQtyEl) totalQtyEl.textContent = totalQty.toLocaleString('id-ID');
        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(grandTotal);
    }

    function addItemRow(preset = null) {
        const gudangId = document.getElementById('gudang_asal_id').value;
        if (!gudangId && !preset) {
            alert('Silakan pilih Dari Gudang (Asal) terlebih dahulu sebelum menambah item.');
            document.getElementById('gudang_asal_id').focus();
            return;
        }

        const template = document.getElementById('rowTemplate').innerHTML;
        const newRowHtml = template.replace(/{INDEX}/g, itemIndex);
        const container = document.getElementById('itemContainer');
        container.insertAdjacentHTML('beforeend', newRowHtml);
        const newRow = container.lastElementChild;

        populateObatSelect(newRow, preset?.master_obat_id || '');

        if (preset) {
            const selectObat = newRow.querySelector('.select-obat');
            if (selectObat && preset.master_obat_id) {
                selectObat.value = preset.master_obat_id;
                onObatSelect(selectObat, preset.no_batch || '');
            }
            const qtyInput = newRow.querySelector('.input-jumlah');
            if (qtyInput && preset.jumlah) {
                qtyInput.value = preset.jumlah;
                onJumlahChange(qtyInput);
            }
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
            alert('Minimal 1 item harus diisi.');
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
        checkGudangNotice();
        const gudangId = document.getElementById('gudang_asal_id').value;
        if (gudangId) {
            handleGudangAsalChange(true);
        } else {
            addItemRow();
        }

        document.getElementById('formPemindahan').addEventListener('submit', function (e) {
            const asal = document.getElementById('gudang_asal_id').value;
            const tujuan = document.getElementById('gudang_tujuan_id').value;

            if (asal && tujuan && asal === tujuan) {
                e.preventDefault();
                alert('Gudang Asal dan Gudang Tujuan tidak boleh sama!');
                return false;
            }
        });
    });
</script>
@endpush
