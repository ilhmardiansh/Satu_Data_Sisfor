<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dataset', function (Blueprint $table): void {
            $table->string('kategori_periode', 24)->default('semester')->after('periode');
            $table->index('kategori_periode');
        });
    }

    public function down(): void
    {
        Schema::table('dataset', function (Blueprint $table): void {
            $table->dropIndex(['kategori_periode']);
            $table->dropColumn('kategori_periode');
        });
    }
};
