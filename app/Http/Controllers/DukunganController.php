<?php

namespace App\Http\Controllers;

use App\Models\Dukungan;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DukunganController extends Controller
{
    public function toggle(Request $request, Laporan $laporan): RedirectResponse
    {
        DB::transaction(function () use ($laporan, $request): void {
            $laporan = Laporan::query()->lockForUpdate()->findOrFail($laporan->id);
            $dukungan = Dukungan::query()
                ->where('laporan_id', $laporan->id)
                ->where('user_id', $request->user()->id)
                ->first();

            if ($dukungan !== null) {
                $dukungan->delete();
                $aksi = 'dukungan_dibatalkan';
            } else {
                $laporan->dukungan()->create(['user_id' => $request->user()->id]);
                $aksi = 'laporan_didukung';
            }

            $laporan->forceFill(['upvotes_count' => $laporan->dukungan()->count()])->save();
            LogAktivitas::create([
                'user_id' => $request->user()->id,
                'aksi' => $aksi,
                'subjek_tipe' => Laporan::class,
                'subjek_id' => $laporan->id,
                'alamat_ip' => $request->ip(),
            ]);
        });

        return back()->with('status', 'Dukungan Anda berhasil diperbarui.');
    }
}
