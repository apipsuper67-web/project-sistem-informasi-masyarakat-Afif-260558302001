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
        Schema::create('riwayat_status_laporans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('laporan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index(['laporan_id', 'created_at']);
        });

        Schema::create('dukungan_laporans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('laporan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['laporan_id', 'user_id']);
        });

        Schema::create('ulasan_laporans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('laporan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();
            $table->unique(['laporan_id', 'user_id']);
        });

        Schema::create('log_aktivitas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('aksi');
            $table->string('subjek_tipe')->nullable();
            $table->unsignedBigInteger('subjek_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->timestamps();
            $table->index(['subjek_tipe', 'subjek_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('ulasan_laporans');
        Schema::dropIfExists('dukungan_laporans');
        Schema::dropIfExists('riwayat_status_laporans');
    }
};
