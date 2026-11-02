<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(): View
    {
        $laporans = Laporan::query()
            ->with('kategori')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('status', '!=', 'ditolak')
            ->latest('id')
            ->get();

        return view('laporans.map', [
            'markers' => $laporans->map(fn (Laporan $laporan): array => [
                'latitude' => (float) $laporan->latitude,
                'longitude' => (float) $laporan->longitude,
                'judul' => $laporan->judul,
                'ticket' => $laporan->ticket_number,
                'kategori' => $laporan->kategori?->nama ?? 'Umum',
                'url' => route('laporan.show', $laporan->ticket_number),
            ]),
        ]);
    }
}
