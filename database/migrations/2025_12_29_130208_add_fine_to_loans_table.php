<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            // Cek dulu apakah kolom 'fine' sudah ada atau belum
            if (!Schema::hasColumn('loans', 'fine')) {
                $table->integer('fine')->default(0)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // Menghapus kolom jika melakukan rollback
            if (Schema::hasColumn('loans', 'fine')) {
                $table->dropColumn('fine');
            }
        });
    }
};
