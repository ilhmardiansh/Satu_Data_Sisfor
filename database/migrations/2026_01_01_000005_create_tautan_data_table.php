<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tautan_data', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 40)->unique();
            $table->foreignId('id_kategori')->nullable()->constrained('kategori')->nullOnDelete();
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->string('kategori_periode', 30)->index(); // tahunan | semester | bulanan | triwulan
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('label_periode', 60)->nullable();
            $table->string('tautan_url', 1000)->nullable();
            $table->string('nama_platform', 80)->nullable();
            $table->string('jalur_berkas', 500)->nullable();
            $table->string('nama_berkas', 255)->nullable();
            $table->unsignedBigInteger('ukuran_berkas')->nullable();
            $table->string('mime_berkas', 120)->nullable();
            $table->string('tipe_akses', 20)->default('private')->index(); // publik | terbatas | private
            $table->string('catatan_akses', 255)->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tautan_data');
    }
};
