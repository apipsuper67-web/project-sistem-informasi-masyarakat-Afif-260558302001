<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instansi extends Model
{
    protected $fillable = ['nama', 'slug', 'wilayah'];

    public function kategoris(): HasMany
    {
        return $this->hasMany(Kategori::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    public function petugas(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
