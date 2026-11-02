<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, Laporan $laporan): RedirectResponse
    {
        abort_unless($laporan->status === 'selesai', 403);

        if ($laporan->ulasan()->where('user_id', $request->user()->id)->exists()) {
            return back()->withErrors(['rating' => 'Anda sudah memberikan penilaian untuk laporan ini.']);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ]);

        $ulasan = $laporan->ulasan()->create([
            'user_id' => $request->user()->id,
            'rating' => $data['rating'],
            'komentar' => $data['komentar'] ?? null,
        ]);
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => 'ulasan_dibuat',
            'subjek_tipe' => $ulasan::class,
            'subjek_id' => $ulasan->id,
            'alamat_ip' => $request->ip(),
        ]);

        return back()->with('status', 'Terima kasih atas penilaian dan ulasan Anda.');
    }
}
