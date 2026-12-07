<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_detail_transaksi_insert');
        DB::unprepared('
            CREATE TRIGGER after_detail_transaksi_insert
            AFTER INSERT ON detail_transaksis
            FOR EACH ROW
            BEGIN
                DECLARE v_jenis_transaksi VARCHAR(50);
                DECLARE v_gudang_asal INT;
                DECLARE v_gudang_tujuan INT;

                SELECT jenis_transaksi, gudang_asal_id, gudang_tujuan_id
                INTO v_jenis_transaksi, v_gudang_asal, v_gudang_tujuan
                FROM transaksis
                WHERE id = NEW.transaksi_id;

                -- Logika PEMASUKAN: simpan/perbarui jumlah dan harga_satuan per batch
                IF v_jenis_transaksi = "pemasukan" THEN
                    IF v_gudang_tujuan IS NOT NULL THEN
                        IF EXISTS (SELECT 1 FROM stok_obats WHERE master_obat_id = NEW.master_obat_id AND no_batch = NEW.no_batch AND gudang_id = v_gudang_tujuan) THEN
                            UPDATE stok_obats
                            SET jumlah = jumlah + NEW.jumlah,
                                harga_satuan = IF(NEW.harga_satuan > 0, NEW.harga_satuan, harga_satuan),
                                exp_date = COALESCE(NEW.exp_date, exp_date),
                                updated_at = NOW()
                            WHERE master_obat_id = NEW.master_obat_id AND no_batch = NEW.no_batch AND gudang_id = v_gudang_tujuan;
                        ELSE
                            INSERT INTO stok_obats (master_obat_id, gudang_id, no_batch, exp_date, harga_satuan, jumlah, created_at, updated_at)
                            VALUES (NEW.master_obat_id, v_gudang_tujuan, NEW.no_batch, NEW.exp_date, COALESCE(NEW.harga_satuan, 0), NEW.jumlah, NOW(), NOW());
                        END IF;
                    END IF;

                -- Logika PENGELUARAN
                ELSEIF v_jenis_transaksi = "pengeluaran" THEN
                    IF v_gudang_asal IS NOT NULL THEN
                        UPDATE stok_obats
                        SET jumlah = jumlah - NEW.jumlah,
                            updated_at = NOW()
                        WHERE master_obat_id = NEW.master_obat_id AND no_batch = NEW.no_batch AND gudang_id = v_gudang_asal;
                    END IF;

                -- Logika PEMINDAHAN: kurangi gudang asal, tambah/insert di gudang tujuan beserta harga_satuan batch
                ELSEIF v_jenis_transaksi = "pemindahan" THEN
                    IF v_gudang_asal IS NOT NULL THEN
                        UPDATE stok_obats
                        SET jumlah = jumlah - NEW.jumlah,
                            updated_at = NOW()
                        WHERE master_obat_id = NEW.master_obat_id AND no_batch = NEW.no_batch AND gudang_id = v_gudang_asal;
                    END IF;

                    IF v_gudang_tujuan IS NOT NULL THEN
                        IF EXISTS (SELECT 1 FROM stok_obats WHERE master_obat_id = NEW.master_obat_id AND no_batch = NEW.no_batch AND gudang_id = v_gudang_tujuan) THEN
                            UPDATE stok_obats
                            SET jumlah = jumlah + NEW.jumlah,
                                harga_satuan = IF(harga_satuan = 0 OR harga_satuan IS NULL, COALESCE(NEW.harga_satuan, 0), harga_satuan),
                                exp_date = COALESCE(exp_date, NEW.exp_date),
                                updated_at = NOW()
                            WHERE master_obat_id = NEW.master_obat_id AND no_batch = NEW.no_batch AND gudang_id = v_gudang_tujuan;
                        ELSE
                            INSERT INTO stok_obats (master_obat_id, gudang_id, no_batch, exp_date, harga_satuan, jumlah, created_at, updated_at)
                            VALUES (NEW.master_obat_id, v_gudang_tujuan, NEW.no_batch, NEW.exp_date, COALESCE(NEW.harga_satuan, 0), NEW.jumlah, NOW(), NOW());
                        END IF;
                    END IF;
                END IF;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Trigger sebelumnya dapat dikembalikan bila diperlukan
    }
};
