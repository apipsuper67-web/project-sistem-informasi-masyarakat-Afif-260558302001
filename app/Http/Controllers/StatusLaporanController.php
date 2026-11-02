<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateLaporanStatusRequest;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use App\Notifications\LaporanStatusDiubah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StatusLaporanController extends Controller
{
    public function update(UpdateLaporanStatusRequest $request, Laporan $laporan): RedirectResponse
    {
        $data = $request->validated();

        $laporan = DB::transaction(function () use ($data, $laporan, $request): Laporan {
            $laporan = Laporan::query()->lockForUpdate()->findOrFail($laporan->id);

            if (
                $request->user()->role === 'petugas'
                && (int) $laporan->instansi_id !== (int) $request->user()->instansi_id
            ) {
                abort(403);
            }

            if (! $laporan->canTransitionTo($data['status'])) {
                throw ValidationException::withMessages([
                    'status' => 'Status laporan sudah berubah. Muat ulang halaman dan coba kembali.',
                ]);
            }

            $laporan->update(['status' => $data['status']]);
            $laporan->riwayatStatuses()->create([
                'user_id' => $request->user()->id,
                'status' => $data['status'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            LogAktivitas::create([
                'user_id' => $request->user()->id,
                'aksi' => 'status_laporan_diubah',
                'subjek_tipe' => Laporan::class,
                'subjek_id' => $laporan->id,
                'metadata' => ['status' => $data['status']],
                'alamat_ip' => $request->ip(),
            ]);

            return $laporan->load('pelapor');
        });

        $laporan->pelapor?->notify(new LaporanStatusDiubah($laporan));

        return back()->with('status', 'Status laporan berhasil diperbarui.');
    }
}
