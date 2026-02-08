<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode_inventaris', 25)->unique();
            $table->date('tanggal_pembelian');
            $table->text('keterangan')->nullable();
            $table->foreignId('subkategori_id')->constrained('subkategoris')->onDelete('cascade');
            $table->timestamp('tanggal_ditambahkan')->useCurrent(); // Otomatis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};