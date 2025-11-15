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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->nullable();
            $table->string('nama');
            $table->string('merk')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('jumlah')->nullable();
            $table->integer('stok')->nullable();
            $table->text('tahun_pembelian')->nullable();
            $table->integer('harga')->nullable();
            $table->string('kategori')->nullable();
            $table->string('lokasi')->nullable();
            $table->enum('kondisi', ['baik', 'rusak ringan', 'sebagian rusak', 'rusak berat', 'sebagian baik'])->default('baik');
            $table->enum('status', ['tersedia', 'tidak tersedia','dipinjam','dikembalikan', 'nonaktif'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
