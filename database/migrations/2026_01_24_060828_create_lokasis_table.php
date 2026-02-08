<?php
// database/migrations/[timestamp]_create_lokasis_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('kode_ruangan')->unique();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index(['kode_ruangan']);
            $table->index(['nama_lokasi']);
        });

        // Tambahkan kolom lokasi_id ke tabel inventaris
        Schema::table('inventaris', function (Blueprint $table) {
            $table->foreignId('lokasi_id')
                  ->nullable()
                  ->after('subkategori_id')
                  ->constrained('lokasis')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });
        
        Schema::dropIfExists('lokasis');
    }
};