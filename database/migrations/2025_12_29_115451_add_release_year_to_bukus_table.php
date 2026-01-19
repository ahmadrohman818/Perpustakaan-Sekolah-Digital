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
        Schema::table('bukus', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->year('release_year')->nullable()->after('unique_code');
        });
    }

    public function down(): void
    {
        Schema::table('bukus', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->dropColumn('release_year');
        });
    }
};
