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
        Schema::table('master_obats', function (Blueprint $table) {
            $table->string('no_batch', 100)->nullable()->after('kode_kemkes');
        });

        // Pindahkan data batch lama yang tersimpan di kode_kemkes untuk kategori non-Logistik (Obat)
        DB::table('master_obats')
            ->where('kategori', '!=', 'Logistik')
            ->whereNotNull('kode_kemkes')
            ->update([
                'no_batch' => DB::raw('kode_kemkes'),
                'kode_kemkes' => null,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('master_obats')
            ->where('kategori', '!=', 'Logistik')
            ->whereNull('kode_kemkes')
            ->whereNotNull('no_batch')
            ->update([
                'kode_kemkes' => DB::raw('no_batch'),
            ]);

        Schema::table('master_obats', function (Blueprint $table) {
            $table->dropColumn('no_batch');
        });
    }
};
