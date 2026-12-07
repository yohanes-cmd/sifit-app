<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->date('tgl_sbbk')->nullable()->after('tanggal');
            $table->date('tgl_diterima')->nullable()->after('tgl_sbbk');
        });

        // Backfill data pemasukan lama agar tetap memiliki tgl_diterima
        DB::table('transaksis')
            ->where('jenis_transaksi', 'pemasukan')
            ->whereNull('tgl_diterima')
            ->update(['tgl_diterima' => DB::raw('tanggal')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['tgl_sbbk', 'tgl_diterima']);
        });
    }
};
