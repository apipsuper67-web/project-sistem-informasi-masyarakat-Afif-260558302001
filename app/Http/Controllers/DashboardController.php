<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $isStaff = in_array($user->role, ['petugas', 'admin'], true);
        $laporanQuery = Laporan::query();

        if ($user->role === 'petugas') {
            $laporanQuery->where('instansi_id', $user->instansi_id ?? 0);
        } elseif ($user->role === 'warga') {
            $laporanQuery->whereBelongsTo($user, 'pelapor');
        }

        $laporanSelesai = (clone $laporanQuery)
            ->where('status', 'selesai')
            ->get(['created_at', 'updated_at']);
        $rataRataJam = $laporanSelesai->avg(
            fn (Laporan $laporan): float => $laporan->created_at->diffInMinutes($laporan->updated_at) / 60,
        );

        $instansis = Instansi::query()
            ->withCount(['laporans' => function (Builder $query) use ($user): void {
                if ($user->role === 'petugas') {
                    $query->where('instansi_id', $user->instansi_id ?? 0);
                }
            }])
            ->orderByDesc('laporans_count')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'isStaff' => $isStaff,
            'statistics' => [
                'total' => (clone $laporanQuery)->count(),
                'diterima' => (clone $laporanQuery)->where('status', 'diterima')->count(),
                'diproses' => (clone $laporanQuery)->whereIn('status', ['diverifikasi', 'diproses'])->count(),
                'selesai' => (clone $laporanQuery)->where('status', 'selesai')->count(),
                'rata_rata_jam' => round($rataRataJam ?? 0, 1),
            ],
            'instansis' => $instansis,
            'kategoris' => Kategori::query()
                ->withCount(['laporans' => function (Builder $query) use ($user): void {
                    if ($user->role === 'petugas') {
                        $query->where('instansi_id', $user->instansi_id ?? 0);
                    }
                }])
                ->orderByDesc('laporans_count')
                ->limit(5)
                ->get(),
            'laporans' => (clone $laporanQuery)
                ->with(['kategori', 'instansi'])
                ->latest('id')
                ->paginate(8),
        ]);
    }
}
