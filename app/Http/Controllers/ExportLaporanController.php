<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportLaporanController extends Controller
{
    public function csv(Request $request): StreamedResponse
    {
        $laporans = $this->laporanQuery($request)
            ->with(['kategori', 'instansi'])
            ->latest('id')
            ->get();

        return response()->streamDownload(function () use ($laporans): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nomor tiket', 'Judul', 'Kategori', 'Instansi', 'Status', 'Lokasi', 'Tanggal'], ';', '"', '\\');
            $safeCell = static function (?string $value): string {
                $value ??= '';

                return preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
            };

            foreach ($laporans as $laporan) {
                fputcsv($handle, [
                    $safeCell($laporan->ticket_number),
                    $safeCell($laporan->judul),
                    $safeCell($laporan->kategori?->nama),
                    $safeCell($laporan->instansi?->nama),
                    $safeCell(Laporan::STATUSES[$laporan->status] ?? $laporan->status),
                    $safeCell($laporan->lokasi),
                    $safeCell($laporan->created_at->format('Y-m-d H:i')),
                ], ';', '"', '\\');
            }

            fclose($handle);
        }, 'laporan-e-report-'.now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function print(Request $request): View
    {
        return view('dashboard.print', [
            'laporans' => $this->laporanQuery($request)
                ->with(['kategori', 'instansi'])
                ->latest('id')
                ->get(),
        ]);
    }

    private function laporanQuery(Request $request): Builder
    {
        $user = $request->user();
        $query = Laporan::query();

        if ($user->role === 'petugas') {
            $query->where('instansi_id', $user->instansi_id ?? 0);
        }

        return $query;
    }
}
