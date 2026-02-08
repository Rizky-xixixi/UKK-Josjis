<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman', 20)->unique();
            $table->foreignId('peminjam_id')->constrained('peminjam')->onDelete('cascade');
            $table->date('tanggal_dipinjam');
            $table->time('waktu_dipinjam');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->time('waktu_dikembalikan')->nullable();
            $table->enum('status', ['dipinjam', 'dikembalikan', 'rusak', 'hilang'])->default('dipinjam');
            $table->boolean('terlambat')->default(false);
            $table->text('catatan')->nullable();
            $table->string('catatan_pengembalian')->nullable(); // DITAMBAHKAN
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('user_pengembalian_id')->nullable()->constrained('users')->onDelete('set null'); // DITAMBAHKAN
            $table->timestamps();
        });

        // TABEL DETAIL PEMINJAMAN (untuk multiple items)
        Schema::create('peminjaman_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->onDelete('cascade');
            $table->foreignId('inventaris_id')->constrained('inventaris')->onDelete('cascade');
            $table->integer('jumlah')->default(1);
            $table->enum('status_barang', ['baik', 'rusak', 'hilang'])->default('baik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_detail');
        Schema::dropIfExists('peminjaman');
    }
};