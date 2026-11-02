<?php

use App\Models\Instansi;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use App\Models\User;
use App\Notifications\LaporanStatusDiubah;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('creates a report, assigns its agency, and records the first status', function () {
    Storage::fake('public');
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['role' => 'warga']);

    $response = $this->actingAs($warga)->post(route('laporan.store'), [
        'judul' => 'Jalan berlubang di Jalan Melati',
        'kategori_id' => $kategori->id,
        'deskripsi' => 'Lubang besar di dekat sekolah membuat kendaraan sulit melintas.',
        'lokasi' => 'Jalan Melati, Kelurahan Sukamaju',
        'latitude' => '-6.2000000',
        'longitude' => '106.8166660',
        'foto' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
    ]);

    $laporan = Laporan::query()->where('judul', 'Jalan berlubang di Jalan Melati')->firstOrFail();

    $response->assertRedirect(route('laporan.show', $laporan->ticket_number));
    $response->assertSessionHas('status');
    expect($laporan->ticket_number)->toStartWith('EPR-')
        ->and($laporan->status)->toBe('diterima')
        ->and($laporan->instansi_id)->toBe($instansi->id);
    Storage::disk('public')->assertExists($laporan->foto);
    $this->assertDatabaseHas('riwayat_status_laporans', [
        'laporan_id' => $laporan->id,
        'status' => 'diterima',
    ]);
    $this->assertDatabaseHas('log_aktivitas', [
        'aksi' => 'laporan_dibuat',
        'subjek_id' => $laporan->id,
    ]);
});

it('rejects attachments larger than the allowed size', function () {
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['role' => 'warga']);

    $response = $this->actingAs($warga)->post(route('laporan.store'), [
        'judul' => 'Jalan berlubang di Jalan Melati',
        'kategori_id' => $kategori->id,
        'deskripsi' => 'Lubang besar di dekat sekolah membuat kendaraan sulit melintas.',
        'lokasi' => 'Jalan Melati, Kelurahan Sukamaju',
        'latitude' => '-6.2000000',
        'longitude' => '106.8166660',
        'foto' => UploadedFile::fake()->create('bukti.jpg', 10241, 'image/jpeg'),
    ]);

    $response->assertSessionHasErrors('foto');
    $this->assertDatabaseCount('laporans', 0);
});

it('sends an email and audit entry when authorized staff verifies a report', function () {
    Notification::fake();
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['role' => 'warga']);
    $petugas = User::factory()->create(['role' => 'petugas', 'instansi_id' => $instansi->id]);
    $laporan = Laporan::create([
        'pelapor_id' => $warga->id,
        'kategori_id' => $kategori->id,
        'instansi_id' => $instansi->id,
        'judul' => 'Lampu taman mati',
        'deskripsi' => 'Lampu di taman lingkungan padam selama dua malam berturut-turut.',
        'tanggal' => today(),
        'lokasi' => 'Taman Melati',
    ]);

    $response = $this->actingAs($petugas)->patch(route('petugas.laporan.status', $laporan), [
        'status' => 'diverifikasi',
        'catatan' => 'Petugas telah memeriksa laporan.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('status');
    $this->assertDatabaseHas('laporans', ['id' => $laporan->id, 'status' => 'diverifikasi']);
    $this->assertDatabaseHas('riwayat_status_laporans', [
        'laporan_id' => $laporan->id,
        'status' => 'diverifikasi',
        'catatan' => 'Petugas telah memeriksa laporan.',
    ]);
    $this->assertDatabaseHas('log_aktivitas', [
        'aksi' => 'status_laporan_diubah',
        'subjek_id' => $laporan->id,
    ]);
    Notification::assertSentTo($warga, LaporanStatusDiubah::class);
});

it('prevents a citizen from seeing another citizen dashboard reports', function () {
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['role' => 'warga']);
    $wargaLain = User::factory()->create(['role' => 'warga']);

    foreach ([[$warga, 'Laporan saya'], [$wargaLain, 'Laporan rahasia orang lain']] as [$pemilik, $judul]) {
        Laporan::create([
            'pelapor_id' => $pemilik->id,
            'kategori_id' => $kategori->id,
            'instansi_id' => $instansi->id,
            'judul' => $judul,
            'deskripsi' => 'Keterangan laporan yang cukup untuk dicatat dan ditindaklanjuti.',
            'tanggal' => today(),
            'lokasi' => 'Jalan Melati',
        ]);
    }

    $response = $this->actingAs($warga)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('Laporan saya')
        ->assertDontSee('Laporan rahasia orang lain');
});

it('lets a verified citizen toggle support on a public report', function () {
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['role' => 'warga']);
    $laporan = Laporan::create([
        'pelapor_id' => $warga->id,
        'kategori_id' => $kategori->id,
        'instansi_id' => $instansi->id,
        'judul' => 'Jalan berlubang di Jalan Kenanga',
        'deskripsi' => 'Lubang di dekat halte membuat perjalanan warga kurang aman.',
        'tanggal' => today(),
        'lokasi' => 'Jalan Kenanga',
    ]);

    $this->actingAs($warga)
        ->from(route('laporan.show', $laporan->ticket_number))
        ->post(route('laporan.dukungan', $laporan))
        ->assertRedirect(route('laporan.show', $laporan->ticket_number));

    $this->assertDatabaseHas('dukungan_laporans', [
        'laporan_id' => $laporan->id,
        'user_id' => $warga->id,
    ]);
    expect($laporan->fresh()->upvotes_count)->toBe(1);
});

it('authenticates with a phone number while keeping it encrypted at rest', function () {
    $phone = '081234567890';
    $warga = User::factory()->create([
        'role' => 'warga',
        'phone' => $phone,
    ]);
    $warga->forceFill(['phone_hash' => User::phoneHash($phone)])->save();

    $storedPhone = DB::table('users')->where('id', $warga->id)->value('phone');
    $response = $this->post(route('login'), [
        'identifier' => '+62 812-3456-7890',
        'password' => 'Password123!',
    ]);

    expect($storedPhone)->not->toBe($phone);
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($warga);
});

it('does not expose the identity of an anonymous reporter on the public page', function () {
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['name' => 'Nama Rahasia Warga']);
    $laporan = Laporan::create([
        'pelapor_id' => $warga->id,
        'kategori_id' => $kategori->id,
        'instansi_id' => $instansi->id,
        'judul' => 'Jalan rusak dekat sekolah',
        'deskripsi' => 'Permukaan jalan rusak dan perlu diperbaiki sebelum bertambah parah.',
        'tanggal' => today(),
        'lokasi' => 'Jalan Sekolah',
        'is_anonymous' => true,
    ]);
    RiwayatStatus::create([
        'laporan_id' => $laporan->id,
        'user_id' => $warga->id,
        'status' => 'diterima',
        'catatan' => 'Laporan diterima.',
    ]);

    $response = $this->get(route('laporan.show', $laporan->ticket_number));

    $response->assertOk()
        ->assertSee('Warga anonim')
        ->assertDontSee('Nama Rahasia Warga')
        ->assertDontSee($warga->email);
});

it('registers a citizen with an encrypted phone and sends an email verification link', function () {
    Notification::fake();

    $response = $this->post(route('register'), [
        'name' => 'Warga Baru',
        'email' => 'warga.baru@example.test',
        'phone' => '081234567890',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'website' => '',
    ]);

    $response->assertRedirect(route('verification.notice'));
    $warga = User::query()->where('email', 'warga.baru@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($warga);
    expect($warga->phone)->toBe('081234567890')
        ->and(DB::table('users')->where('id', $warga->id)->value('phone'))->not->toBe('081234567890');
    Notification::assertSentTo($warga, VerifyEmail::class);
});

it('lets administrators add an agency and assign its staff', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $warga = User::factory()->create(['role' => 'warga']);

    $response = $this->actingAs($admin)->post(route('admin.instansi.store'), [
        'nama' => 'Dinas Kesehatan',
        'wilayah' => 'Kecamatan Utara',
    ]);

    $response->assertRedirect();
    $instansi = Instansi::query()->where('slug', 'dinas-kesehatan')->firstOrFail();

    $this->actingAs($admin)->patch(route('admin.pengguna.update', $warga), [
        'role' => 'petugas',
        'instansi_id' => $instansi->id,
    ])->assertRedirect();

    $this->assertDatabaseHas('users', [
        'id' => $warga->id,
        'role' => 'petugas',
        'instansi_id' => $instansi->id,
    ]);
    $this->assertDatabaseHas('log_aktivitas', [
        'aksi' => 'peran_pengguna_diubah',
        'subjek_id' => $warga->id,
    ]);
});

it('rejects invalid report status transitions', function () {
    $instansi = Instansi::create(['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu']);
    $kategori = Kategori::create([
        'instansi_id' => $instansi->id,
        'nama' => 'Jalan rusak',
        'slug' => 'jalan-rusak',
        'is_active' => true,
    ]);
    $warga = User::factory()->create(['role' => 'warga']);
    $petugas = User::factory()->create(['role' => 'petugas', 'instansi_id' => $instansi->id]);
    $laporan = Laporan::create([
        'pelapor_id' => $warga->id,
        'kategori_id' => $kategori->id,
        'instansi_id' => $instansi->id,
        'judul' => 'Lampu taman mati',
        'deskripsi' => 'Lampu di taman lingkungan padam selama dua malam berturut-turut.',
        'tanggal' => today(),
        'lokasi' => 'Taman Melati',
    ]);

    $response = $this->actingAs($petugas)->patch(route('petugas.laporan.status', $laporan), [
        'status' => 'selesai',
    ]);

    $response->assertSessionHasErrors('status');
    $this->assertDatabaseHas('laporans', ['id' => $laporan->id, 'status' => 'diterima']);
    $this->assertDatabaseMissing('riwayat_status_laporans', [
        'laporan_id' => $laporan->id,
        'status' => 'selesai',
    ]);
});
