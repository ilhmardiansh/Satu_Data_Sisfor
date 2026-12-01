<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_data', function (Blueprint $table): void {
            $table->string('instansi_pemohon', 180)->nullable()->after('nim_pemohon');
            $table->string('status_pemohon', 60)->nullable()->after('instansi_pemohon');
            $table->string('surat_permohonan_path', 255)->nullable()->after('alasan');
            $table->string('surat_permohonan_nama', 200)->nullable()->after('surat_permohonan_path');
            $table->unsignedInteger('surat_permohonan_size')->nullable()->after('surat_permohonan_nama');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_data', function (Blueprint $table): void {
            $table->dropColumn([
                'instansi_pemohon',
                'status_pemohon',
                'surat_permohonan_path',
                'surat_permohonan_nama',
                'surat_permohonan_size',
            ]);
        });
    }
};
