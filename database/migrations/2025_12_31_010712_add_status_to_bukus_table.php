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
        if (!Schema::hasColumn('bukus', 'status')) {
            Schema::table('bukus', function (Blueprint $table) {
                $table->string('status')->default('Tersedia')->after('name');
            });
        }
    }

    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
