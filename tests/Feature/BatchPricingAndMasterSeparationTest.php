<?php

namespace Tests\Feature;

use App\Models\Gudang;
use App\Models\MasterObat;
use App\Models\Opd;
use App\Models\Pemasok;
use App\Models\Pengangkut;
use App\Models\Program;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BatchPricingAndMasterSeparationTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_admin');
    }

    public function test_master_obat_and_logistik_are_separated_and_store_no_batch(): void
    {
        $obatRes = $this->actingAs($this->superAdmin)->post(route('master-obat.store'), [
            'kode_obat' => 'OBT-SEP-001',
            'nama_obat' => 'Amoxicillin 500mg Test',
            'no_batch' => 'BATCH-OBT-01',
            'kategori' => 'Obat',
            'satuan' => 'Tablet',
            'golongan_obat' => 'Obat Keras',
        ]);
        $obatRes->assertRedirect(route('master-obat.index'));

        $logRes = $this->actingAs($this->superAdmin)->post(route('master-obat.store'), [
            'kode_obat' => 'LOG-SEP-001',
            'nama_obat' => 'Spuit 3ml Test',
            'no_batch' => 'LOT-LOG-01',
            'kode_kemkes' => 'KFA-9901',
            'kategori' => 'Logistik',
            'satuan' => 'Pcs',
        ]);
        $logRes->assertRedirect(route('master-logistik.index'));

        $this->assertDatabaseHas('master_obats', [
            'kode_obat' => 'OBT-SEP-001',
            'no_batch' => 'BATCH-OBT-01',
            'kode_kemkes' => null,
            'kategori' => 'Obat',
        ]);

        $this->assertDatabaseHas('master_obats', [
            'kode_obat' => 'LOG-SEP-001',
            'no_batch' => 'LOT-LOG-01',
            'kode_kemkes' => 'KFA-9901',
            'kategori' => 'Logistik',
        ]);

        // Halaman Master Obat hanya menampilkan Obat
        $indexObat = $this->actingAs($this->superAdmin)->get(route('master-obat.index'));
        $indexObat->assertStatus(200);
        $indexObat->assertSee('Amoxicillin 500mg Test');
        $indexObat->assertDontSee('Spuit 3ml Test');

        // Halaman Master Logistik hanya menampilkan Logistik
        $indexLogistik = $this->actingAs($this->superAdmin)->get(route('master-logistik.index'));
        $indexLogistik->assertStatus(200);
        $indexLogistik->assertSee('Spuit 3ml Test');
        $indexLogistik->assertDontSee('Amoxicillin 500mg Test');
    }

    public function test_pemasukan_pusat_stores_dates_and_different_prices_per_batch(): void
    {
        $gudang = Gudang::firstOrCreate(['nama_gudang' => 'Gudang Pusat Test'], ['tipe' => 'pusat']);
        $pemasok = Pemasok::firstOrCreate(['nama_pemasok' => 'PT Kimia Farma Test']);
        $obat = MasterObat::create([
            'kode_obat' => 'OBT-PRC-001',
            'nama_obat' => 'Paracetamol 500mg',
            'kategori' => 'Obat',
            'satuan' => 'Tablet',
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('pemasukan.store'), [
            'tgl_sbbk' => '2026-12-01',
            'tgl_diterima' => '2026-12-03',
            'nomor_surat' => 'IN/TEST/2026/001',
            'gudang_tujuan_id' => $gudang->id,
            'pemasok_id' => $pemasok->id,
            'catatan' => 'Pengadaan dua batch harga berbeda',
            'items' => [
                [
                    'master_obat_id' => $obat->id,
                    'no_batch' => 'BATCH-A',
                    'exp_date' => '2028-01-01',
                    'jumlah' => 100,
                    'harga_satuan' => 1200,
                ],
                [
                    'master_obat_id' => $obat->id,
                    'no_batch' => 'BATCH-B',
                    'exp_date' => '2028-06-01',
                    'jumlah' => 50,
                    'harga_satuan' => 1500,
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();

        $trx = Transaksi::where('nomor_surat', 'IN/TEST/2026/001')->firstOrFail();
        $this->assertEquals('2026-12-01', $trx->tgl_sbbk);
        $this->assertEquals('2026-12-03', $trx->tgl_diterima);
        $this->assertEquals(195000.0, $trx->subtotal_items);

        // Trigger harus menyalin harga_satuan masing-masing batch ke stok_obats
        $this->assertDatabaseHas('stok_obats', [
            'gudang_id' => $gudang->id,
            'master_obat_id' => $obat->id,
            'no_batch' => 'BATCH-A',
            'jumlah' => 100,
            'harga_satuan' => 1200.00,
        ]);

        $this->assertDatabaseHas('stok_obats', [
            'gudang_id' => $gudang->id,
            'master_obat_id' => $obat->id,
            'no_batch' => 'BATCH-B',
            'jumlah' => 50,
            'harga_satuan' => 1500.00,
        ]);

        // Halaman detail menampilkan harga satuan terkecil & total harga
        $showRes = $this->actingAs($this->superAdmin)->get(route('pemasukan.show', $trx->id));
        $showRes->assertStatus(200);
        $showRes->assertSee('1.200');
        $showRes->assertSee('1.500');
        $showRes->assertSee('195.000');

        // Pemasukan batch sama dengan harga berbeda harus ditolak
        $conflictRes = $this->actingAs($this->superAdmin)->post(route('pemasukan.store'), [
            'tgl_sbbk' => '2026-12-05',
            'tgl_diterima' => '2026-12-06',
            'nomor_surat' => 'IN/TEST/2026/002',
            'gudang_tujuan_id' => $gudang->id,
            'items' => [
                [
                    'master_obat_id' => $obat->id,
                    'no_batch' => 'BATCH-A',
                    'exp_date' => '2028-01-01',
                    'jumlah' => 10,
                    'harga_satuan' => 9999,
                ],
            ],
        ]);
        $conflictRes->assertSessionHas('error');
    }

    public function test_pengeluaran_and_pemindahan_follow_batch_price_from_pemasukan(): void
    {
        $gudangAsal = Gudang::firstOrCreate(['nama_gudang' => 'Gudang Pusat A Test'], ['tipe' => 'pusat']);
        $gudangTujuan = Gudang::firstOrCreate(['nama_gudang' => 'Gudang Pusat B Test'], ['tipe' => 'pusat']);
        $program = Program::firstOrCreate(['nama' => 'Program Uji Harga'], ['kode' => 'PRG-UJI']);
        $pengangkut = Pengangkut::firstOrCreate(['nama' => 'Kurir Uji'], ['jenis_kendaraan' => 'Box']);
        $opd = Opd::create(['nama_opd' => 'Puskesmas Uji Harga']);

        $obat = MasterObat::create([
            'kode_obat' => 'OBT-FLOW-001',
            'nama_obat' => 'Cefadroxil 500mg',
            'kategori' => 'Obat',
            'satuan' => 'Kapsul',
            'status' => 'published',
        ]);

        // 1. Pemasukan awal masuk ke Gudang A dengan harga Rp 2.500 / kapsul
        $this->actingAs($this->superAdmin)->post(route('pemasukan.store'), [
            'tgl_sbbk' => '2026-12-01',
            'tgl_diterima' => '2026-12-02',
            'nomor_surat' => 'IN/FLOW/001',
            'gudang_tujuan_id' => $gudangAsal->id,
            'items' => [
                [
                    'master_obat_id' => $obat->id,
                    'no_batch' => 'BATCH-FLOW-01',
                    'exp_date' => '2028-05-01',
                    'jumlah' => 100,
                    'harga_satuan' => 2500,
                ],
            ],
        ])->assertSessionHasNoErrors();

        // 2. Pemindahan dari Gudang A ke Gudang B sebanyak 40 kapsul
        $this->actingAs($this->superAdmin)->post(route('pemindahan.store'), [
            'tanggal' => '2026-12-04',
            'nomor_surat' => 'TR/FLOW/001',
            'gudang_asal_id' => $gudangAsal->id,
            'gudang_tujuan_id' => $gudangTujuan->id,
            'items' => [
                [
                    'master_obat_id' => $obat->id,
                    'no_batch' => 'BATCH-FLOW-01',
                    'jumlah' => 40,
                ],
            ],
        ])->assertSessionHasNoErrors();

        $pemindahanTrx = Transaksi::where('nomor_surat', 'TR/FLOW/001')->firstOrFail();
        $this->assertDatabaseHas('detail_transaksis', [
            'transaksi_id' => $pemindahanTrx->id,
            'master_obat_id' => $obat->id,
            'no_batch' => 'BATCH-FLOW-01',
            'jumlah' => 40,
            'harga_satuan' => 2500.00,
        ]);

        // Trigger pemindahan wajib membawa harga_satuan ke stok_obats Gudang B
        $this->assertDatabaseHas('stok_obats', [
            'gudang_id' => $gudangTujuan->id,
            'master_obat_id' => $obat->id,
            'no_batch' => 'BATCH-FLOW-01',
            'jumlah' => 40,
            'harga_satuan' => 2500.00,
        ]);

        // 3. Pengeluaran (SBBK) dari Gudang B: meski request mencoba kirim harga palsu 999, backend harus paksa ikut harga batch (2500)
        $this->actingAs($this->superAdmin)->post(route('pengeluaran.store'), [
            'tanggal' => '2026-12-05',
            'nomor_surat' => 'SBBK/FLOW/001',
            'gudang_id' => $gudangTujuan->id,
            'program_id' => $program->id,
            'pengangkut_id' => $pengangkut->id,
            'instansi_id' => $opd->id,
            'pajak_invoice' => 'NO TAX',
            'master_obat_id' => [$obat->id],
            'no_batch' => ['BATCH-FLOW-01'],
            'jumlah' => [10],
            'harga_satuan' => [999],
        ])->assertSessionHasNoErrors();

        $sbbkTrx = Transaksi::where('nomor_surat', 'SBBK/FLOW/001')->firstOrFail();
        $this->assertDatabaseHas('detail_transaksis', [
            'transaksi_id' => $sbbkTrx->id,
            'master_obat_id' => $obat->id,
            'no_batch' => 'BATCH-FLOW-01',
            'jumlah' => 10,
            'harga_satuan' => 2500.00,
        ]);
        $this->assertEquals(25000.0, $sbbkTrx->grand_total);
    }
}
