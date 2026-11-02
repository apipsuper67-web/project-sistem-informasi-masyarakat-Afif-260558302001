@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-welcome">
        <div>
            <span class="eyebrow">{{ $isStaff ? 'RUANG KERJA INSTANSI' : 'DASHBOARD WARGA' }}</span>
            <h1>Selamat datang, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }} <span aria-hidden="true">✦</span></h1>
            <p class="muted">{{ $isStaff ? 'Pantau laporan dan tindak lanjut yang menjadi tanggung jawabmu.' : 'Pantau laporan yang kamu kirim dan kabar terbaru dari lingkunganmu.' }}</p>
        </div>
        <div class="dashboard-actions">
            @if ($isStaff)
                @if (auth()->user()->role === 'admin')
                    <a class="button button-outline" href="{{ route('admin.manage') }}">Kelola data <span aria-hidden="true">⚙</span></a>
                @endif
                <a class="button button-outline" href="{{ route('petugas.ekspor.cetak') }}">Cetak / PDF <span aria-hidden="true">↗</span></a>
                <a class="button button-primary" href="{{ route('petugas.ekspor.csv') }}">Ekspor Excel <span aria-hidden="true">↓</span></a>
            @elseif (auth()->user()->role === 'warga')
                <a class="button button-primary" href="{{ route('laporan.create') }}">＋ Buat pengaduan</a>
            @endif
        </div>
    </div>

    <section class="stat-grid dashboard-stat-grid" aria-label="Statistik pengaduan">
        <article class="stat-card">
            <span class="stat-icon stat-icon-blue">▦</span>
            <div><span class="stat-label">{{ $isStaff ? 'Total pengaduan' : 'Laporan saya' }}</span><strong>{{ number_format($statistics['total']) }}</strong><small>semua laporan tercatat</small></div>
            <span class="stat-spark spark-blue">⌁</span>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-orange">◷</span>
            <div><span class="stat-label">Menunggu verifikasi</span><strong>{{ number_format($statistics['diterima']) }}</strong><small>perlu tindak lanjut</small></div>
            <span class="stat-spark spark-orange">⌁</span>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-violet">↗</span>
            <div><span class="stat-label">Sedang diproses</span><strong>{{ number_format($statistics['diproses']) }}</strong><small>oleh petugas</small></div>
            <span class="stat-spark spark-violet">⌁</span>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-green">✓</span>
            <div><span class="stat-label">Selesai ditangani</span><strong>{{ number_format($statistics['selesai']) }}</strong><small>
                @if ($isStaff)
                    rata-rata {{ $statistics['rata_rata_jam'] }} jam
                @else
                    laporan dituntaskan
                @endif
            </small></div>
            <span class="stat-spark spark-green">⌁</span>
        </article>
    </section>

    @if ($isStaff)
        <section class="analytics-grid">
            <div class="panel analytics-panel">
                <div class="panel-heading">
                    <div><span class="eyebrow">DISTRIBUSI LAPORAN</span><h2>Instansi tujuan</h2></div>
                    <span class="panel-period">Semua waktu</span>
                </div>
                @php($maximumInstansi = max(1, (int) $instansis->max('laporans_count')))
                <div class="bar-chart">
                    @forelse ($instansis as $instansi)
                        <div class="bar-row">
                            <span>{{ $instansi->nama }}</span>
                            <div class="bar-track"><i style="width: {{ min(100, ($instansi->laporans_count / $maximumInstansi) * 100) }}%"></i></div>
                            <strong>{{ number_format($instansi->laporans_count) }}</strong>
                        </div>
                    @empty
                        <p class="muted">Belum ada data instansi.</p>
                    @endforelse
                </div>
                <div class="chart-legend"><span><i></i> Jumlah pengaduan yang ditangani</span></div>
            </div>
            <div class="panel category-panel">
                <div class="panel-heading">
                    <div><span class="eyebrow">TOPIK TERBANYAK</span><h2>Kategori laporan</h2></div>
                    <span class="category-total">{{ number_format($statistics['total']) }}<small> laporan</small></span>
                </div>
                <div class="category-list">
                    @forelse ($kategoris as $kategori)
                        <div class="category-row">
                            <span class="category-dot category-dot-{{ $kategori->warna }}"></span>
                            <span>{{ $kategori->nama }}</span>
                            <strong>{{ number_format($kategori->laporans_count) }}</strong>
                        </div>
                    @empty
                        <p class="muted">Belum ada kategori laporan.</p>
                    @endforelse
                </div>
                <a class="text-link" href="{{ route('laporan.index') }}">Jelajahi laporan <span aria-hidden="true">→</span></a>
            </div>
        </section>
    @else
        <section class="resident-dashboard-grid">
            <div class="panel resident-callout">
                <div class="callout-illustration" aria-hidden="true"><span>⌖</span><i></i><b></b></div>
                <div><span class="eyebrow">PANTAU SAMPAI TUNTAS</span><h2>Setiap laporan punya cerita.</h2><p class="muted">Lihat riwayat tindak lanjut, berikan dukungan, dan bagikan nomor tiket jika perlu.</p><a class="text-link" href="{{ route('laporan.index') }}">Lihat semua laporan <span aria-hidden="true">→</span></a></div>
            </div>
        </section>
    @endif

    <section class="panel dashboard-reports-panel">
        <div class="section-heading section-heading-compact">
            <div><span class="eyebrow">{{ $isStaff ? 'ANTRIAN TERBARU' : 'RIWAYAT PENGADUAN' }}</span><h2>{{ $isStaff ? 'Laporan terbaru' : 'Laporan saya' }}</h2></div>
            <a class="text-link" href="{{ route('laporan.index') }}">Lihat ruang publik <span aria-hidden="true">→</span></a>
        </div>
        <div class="dashboard-report-list">
            @forelse ($laporans as $laporan)
                <a class="dashboard-report-row" href="{{ route('laporan.show', $laporan->ticket_number) }}">
                    <span class="report-row-icon category-{{ $laporan->kategori?->warna ?? 'teal' }}">⌖</span>
                    <span class="dashboard-report-copy">
                        <strong>{{ $laporan->judul }}</strong>
                        <small>{{ $laporan->ticket_number }} · {{ $laporan->instansi?->nama ?? 'Menunggu penugasan' }}</small>
                    </span>
                    <span class="status-pill status-{{ $laporan->status }}">{{ \App\Models\Laporan::STATUSES[$laporan->status] ?? $laporan->status }}</span>
                    <time>{{ $laporan->created_at->format('d M Y') }}</time>
                    <span class="row-arrow" aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="empty-state empty-state-inline">
                    <span class="empty-icon">▦</span>
                    <h3>Belum ada pengaduan</h3>
                    <p>{{ $isStaff ? 'Belum ada laporan untuk ditampilkan.' : 'Saat kamu mengirim laporan, statusnya akan muncul di sini.' }}</p>
                    @if (! $isStaff)
                        <a class="button button-primary button-small" href="{{ route('laporan.create') }}">Buat pengaduan</a>
                    @endif
                </div>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $laporans->links() }}</div>
    </section>
@endsection
