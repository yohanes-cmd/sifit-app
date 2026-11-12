<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            if (! Schema::hasColumn('galleries', 'status')) {
                $table->string('status')->default('published')->after('is_active'); // draft, published, scheduled
            }
            if (! Schema::hasColumn('galleries', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $dropCols = [];
            if (Schema::hasColumn('galleries', 'status')) {
                $dropCols[] = 'status';
            }
            if (Schema::hasColumn('galleries', 'published_at')) {
                $dropCols[] = 'published_at';
            }
            if (! empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
