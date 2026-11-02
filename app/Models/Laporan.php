<?php

namespace App\Models;

use Database\Factories\LaporanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Laporan extends Model
{
    /** @use HasFactory<LaporanFactory> */
    use HasFactory;

    public const STATUSES = [
        'diterima' => 'Diterima',
        'diverifikasi' => 'Diverifikasi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    protected $fillable = [
        'pelapor_id',
        'kategori_id',
        'instansi_id',
        'ticket_number',
        'judul',
        'deskripsi',
        'tanggal',
        'foto',
        'lokasi',
        'latitude',
        'longitude',
        'is_anonymous',
        'status',
        'upvotes_count',
    ];

    protected $attributes = [
        'status' => 'diterima',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_anonymous' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Laporan $laporan): void {
            if ($laporan->ticket_number === null) {
                do {
                    $ticketNumber = 'EPR-'.now()->format('y').'-'.strtoupper(Str::random(7));
                } while (self::query()->where('ticket_number', $ticketNumber)->exists());

                $laporan->ticket_number = $ticketNumber;
            }
        });
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function instansi(): BelongsTo
    {
        return $this->belongsTo(Instansi::class);
    }

    public function riwayatStatuses(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->latest();
    }

    public function dukungan(): HasMany
    {
        return $this->hasMany(Dukungan::class);
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    public function canTransitionTo(string $status): bool
    {
        $transitions = [
            'diterima' => ['diverifikasi', 'ditolak'],
            'diverifikasi' => ['diproses', 'ditolak'],
            'diproses' => ['selesai', 'ditolak'],
            'selesai' => [],
            'ditolak' => [],
        ];

        return in_array($status, $transitions[$this->status] ?? [], true);
    }

    public function statusDescription(): string
    {
        return match ($this->status) {
            'diverifikasi' => 'Laporan telah diverifikasi petugas.',
            'diproses' => 'Laporan sedang ditindaklanjuti instansi.',
            'selesai' => 'Laporan telah selesai ditangani.',
            'ditolak' => 'Laporan tidak dapat ditindaklanjuti.',
            default => 'Laporan telah diterima dan menunggu verifikasi.',
        };
    }
}
