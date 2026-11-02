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
        Schema::create('instansis', function (Blueprint $table): void {
            $table->id();
            $table->string('nama')->unique();
            $table->string('slug')->unique();
            $table->string('wilayah')->nullable();
            $table->timestamps();
        });

        Schema::create('kategoris', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('instansi_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('warna', 30)->default('teal');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
        Schema::dropIfExists('instansis');
    }
};
