<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->foreignId('peminjaman_ruangan_id')->constrained('peminjaman')->onDelete('cascade');
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->integer('jumlah')->default(1);
            $table->timestamps();

            $table->unique(['peminjaman_ruangan_id', 'asset_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_assets');
    }
};