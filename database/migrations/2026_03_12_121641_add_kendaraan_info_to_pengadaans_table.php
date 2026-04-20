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
        Schema::table('pengadaans', function (Blueprint $table) {
            $table->string('jenis_kendaraan')->nullable()->after('nama_supplier');
            $table->string('nopol')->nullable()->after('jenis_kendaraan');
        });
    }

    public function down(): void
    {
        Schema::table('pengadaans', function (Blueprint $table) {
            $table->dropColumn(['jenis_kendaraan', 'nopol']);
        });
    }
};
