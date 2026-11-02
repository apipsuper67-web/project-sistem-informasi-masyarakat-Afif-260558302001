<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->text('phone')->nullable()->after('no_whatsapp');
            $table->char('phone_hash', 64)->nullable()->unique()->after('phone');
            $table->foreignId('instansi_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->string('role')->default('warga')->change();
        });

        Schema::table('laporans', function (Blueprint $table): void {
            $table->foreignId('kategori_id')->nullable()->after('pelapor_id')->constrained()->nullOnDelete();
            $table->foreignId('instansi_id')->nullable()->after('kategori_id')->constrained()->nullOnDelete();
            $table->string('ticket_number')->nullable()->unique()->after('id');
            $table->text('lokasi')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->unsignedInteger('upvotes_count')->default(0);
            $table->string('status')->default('diterima')->change();
        });

        DB::table('laporans')->where('status', 'pending')->update(['status' => 'diterima']);
        DB::table('laporans')->where('status', 'proses')->update(['status' => 'diproses']);
        DB::table('laporans')->whereNull('ticket_number')->orderBy('id')->eachById(
            function (object $laporan): void {
                DB::table('laporans')
                    ->where('id', $laporan->id)
                    ->update(['ticket_number' => sprintf('EPR-%s-%06d', now()->format('y'), $laporan->id)]);
            },
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('laporans')->whereIn('status', ['diverifikasi', 'ditolak'])->update(['status' => 'pending']);
        DB::table('laporans')->where('status', 'diterima')->update(['status' => 'pending']);
        DB::table('laporans')->where('status', 'diproses')->update(['status' => 'proses']);

        Schema::table('laporans', function (Blueprint $table): void {
            $table->enum('status', ['pending', 'proses', 'selesai'])->default('pending')->change();
            $table->dropForeign(['kategori_id']);
            $table->dropForeign(['instansi_id']);
            $table->dropUnique(['ticket_number']);
            $table->dropColumn([
                'kategori_id',
                'instansi_id',
                'ticket_number',
                'lokasi',
                'latitude',
                'longitude',
                'is_anonymous',
                'upvotes_count',
            ]);
        });

        DB::table('users')->where('role', 'petugas')->update(['role' => 'warga']);

        Schema::table('users', function (Blueprint $table): void {
            $table->enum('role', ['admin', 'warga'])->default('warga')->change();
            $table->dropForeign(['instansi_id']);
            $table->dropUnique(['phone_hash']);
            $table->dropColumn(['phone', 'phone_hash', 'instansi_id']);
        });
    }
};
