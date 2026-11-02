<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanRequest;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $laporans = Laporan::query()
            ->with(['kategori', 'instansi', 'pelapor'])
            ->withCount('dukungan')
            ->when($request->filled('q'), function (Builder $query) use ($request): void {
                $search = '%'.$request->string('q')->toString().'%';
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', $search)
                        ->orWhere('deskripsi', 'like', $search)
                        ->orWhere('ticket_number', 'like', $search);
                });
            })
            ->when($request->filled('kategori'), function (Builder $query) use ($request): void {
                $query->whereHas('kategori', fn (Builder $kategori): Builder => $kategori
                    ->where('slug', $request->string('kategori')->toString()));
            })
            ->when(
                $request->filled('status') && array_key_exists($request->string('status')->toString(), Laporan::STATUSES),
                fn (Builder $query): Builder => $query->where('status', $request->string('status')->toString()),
            )
            ->when($request->filled('wilayah'), function (Builder $query) use ($request): void {
                $query->where('lokasi', 'like', '%'.$request->string('wilayah')->toString().'%');
            })
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('laporans.index', [
            'laporans' => $laporans,
            'kategoris' => Kategori::query()->where('is_active', true)->orderBy('nama')->get(),
            'statistics' => [
                'total' => Laporan::query()->count(),
                'diproses' => Laporan::query()->whereIn('status', ['diverifikasi', 'diproses'])->count(),
                'selesai' => Laporan::query()->where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('laporans.create', [
            'kategoris' => Kategori::query()->with('instansi')->where('is_active', true)->orderBy('nama')->get(),
        ]);
    }

    public function track(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ticket_number' => ['required', 'string', 'max:32'],
        ]);

        $laporan = Laporan::query()
            ->where('ticket_number', mb_strtoupper(trim($data['ticket_number'])))
            ->firstOrFail();

        return redirect()->route('laporan.show', $laporan->ticket_number);
    }

    public function store(StoreLaporanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $laporan = DB::transaction(function () use ($data, $request): Laporan {
            $kategori = Kategori::query()
                ->where('is_active', true)
                ->findOrFail($data['kategori_id']);

            $foto = null;

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto')->store('laporan', 'public');

                if ($foto === false) {
                    throw new \RuntimeException('Berkas lampiran gagal disimpan.');
                }
            }

            $laporan = Laporan::create([
                'pelapor_id' => $request->user()->id,
                'kategori_id' => $kategori->id,
                'instansi_id' => $kategori->instansi_id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'tanggal' => now()->toDateString(),
                'foto' => $foto,
                'lokasi' => $data['lokasi'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'is_anonymous' => $request->boolean('is_anonymous'),
                'status' => 'diterima',
            ]);

            $laporan->riwayatStatuses()->create([
                'user_id' => $request->user()->id,
                'status' => 'diterima',
                'catatan' => 'Laporan diterima dan diteruskan ke '.($kategori->instansi?->nama ?? 'instansi terkait').'.',
            ]);

            LogAktivitas::create([
                'user_id' => $request->user()->id,
                'aksi' => 'laporan_dibuat',
                'subjek_tipe' => Laporan::class,
                'subjek_id' => $laporan->id,
                'metadata' => ['ticket_number' => $laporan->ticket_number],
                'alamat_ip' => $request->ip(),
            ]);

            return $laporan;
        });

        return redirect()->route('laporan.show', $laporan->ticket_number)
            ->with('status', 'Laporan berhasil dikirim. Simpan nomor tiket untuk memantau tindak lanjutnya.');
    }

    public function show(Laporan $laporan): View
    {
        $laporan->load([
            'kategori',
            'instansi',
            'pelapor',
            'riwayatStatuses.petugas',
            'ulasan.user',
        ])->loadCount('dukungan');

        $user = auth()->user();

        return view('laporans.show', [
            'laporan' => $laporan,
            'sudahMendukung' => $user !== null
                && $laporan->dukungan()->where('user_id', $user->id)->exists(),
            'ulasanSaya' => $user !== null
                ? $laporan->ulasan->firstWhere('user_id', $user->id)
                : null,
            'statusBerikutnya' => collect(Laporan::STATUSES)
                ->filter(fn (string $label, string $status): bool => $laporan->canTransitionTo($status))
                ->all(),
            'canManage' => $user !== null && (
                $user->role === 'admin'
                || ($user->role === 'petugas' && (int) $user->instansi_id === (int) $laporan->instansi_id)
            ),
        ]);
    }
}
