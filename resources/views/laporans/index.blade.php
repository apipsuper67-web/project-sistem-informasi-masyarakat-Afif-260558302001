@extends('layouts.app')

@section('title', 'Pengaduan warga')

@section('content')
    <section class="welcome-banner">
        <div class="welcome-copy">
            <span class="eyebrow eyebrow-light">SUARA WARGA, PERUBAHAN NYATA</span>
            <h1>Lingkungan lebih baik<br>dimulai dari <em>kepedulian.</em></h1>
            <p>Temukan laporan warga, dukung yang paling penting, dan pantau tindak lanjut instansi secara terbuka.</p>
            <div class="welcome-actions">
                @auth
                    @if (auth()->user()->role === 'warga' && auth()->user()->hasVerifiedEmail())
                        <a class="button button-light" href="{{ route('laporan.create') }}">Buat pengaduan <span aria-hidden="true">→</span></a>
                    @elseif (! auth()->user()->hasVerifiedEmail())
                        <a class="button button-light" href="{{ route('verification.notice') }}">Verifikasi email <span aria-hidden="true">→</span></a>
                    @else
                        <a class="button button-light" href="{{ route('dashboard') }}">Buka dashboard <span aria-hidden="true">→</span></a>
                    @endif
                @else
                    <a class="button button-light" href="{{ route('register') }}">Mulai melapor <span aria-hidden="true">→</span></a>
                @endauth
                <a class="button button-ghost-light" href="{{ route('peta') }}">Jelajahi peta <span aria-hidden="true">⌖</span></a>
            </div>
            <div class="welcome-social-proof"><span class="avatar-stack"><i>W</i><i>R</i><i>A</i></span><span>Warga aktif membangun kota yang lebih baik</span></div>
        </div>
        <div class="welcome-visual" aria-hidden="true">
            <div class="visual-sun"></div>
            <div class="visual-city">
                <span class="visual-house house-one"></span><span class="visual-house house-two"></span><span class="visual-house house-three"></span>
                <span class="visual-road"></span><span class="visual-tree tree-one">✳</span><span class="visual-tree tree-two">✳</span>
            </div>
            <div class="visual-report"><span class="visual-report-icon">⌖</span><span><strong>Laporan diteruskan</strong><small>Jalan berlubang · 5 menit lalu</small></span><b>✓</b></div>
        </div>
    </section>

    <section class="stat-grid" aria-label="Ringkasan pengaduan">
        <article class="stat-card">
            <span class="stat-icon stat-icon-blue">▦</span>
            <div><span class="stat-label">Total pengaduan</span><strong>{{ number_format($statistics['total']) }}</strong><small>tercatat di E-Report</small></div>
            <span class="stat-spark spark-blue">⌁</span>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-orange">◷</span>
            <div><span class="stat-label">Sedang ditangani</span><strong>{{ number_format($statistics['diproses']) }}</strong><small>oleh instansi terkait</small></div>
            <span class="stat-spark spark-orange">⌁</span>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-green">✓</span>
            <div><span class="stat-label">Berhasil diselesaikan</span><strong>{{ number_format($statistics['selesai']) }}</strong><small>laporan tuntas</small></div>
            <span class="stat-spark spark-green">⌁</span>
        </article>
    </section>

    <section class="content-grid">
        <div class="main-column">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">RUANG PUBLIK</span>
                    <h2>Pengaduan terbaru</h2>
                    <p class="muted">Lihat perkembangan masalah di lingkungan kita.</p>
                </div>
                <a class="text-link" href="{{ route('peta') }}">Lihat peta <span aria-hidden="true">→</span></a>
            </div>

            <form class="filter-panel" action="{{ route('laporan.index') }}" method="GET">
                <label class="filter-search">
                    <span aria-hidden="true">⌕</span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau nomor tiket">
                </label>
                <label class="filter-select">
                    <span class="sr-only">Kategori</span>
                    <select name="kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->slug }}" @selected(request('kategori') === $kategori->slug)>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="filter-select">
                    <span class="sr-only">Status</span>
                    <select name="status">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Laporan::STATUSES as $status => $label)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="filter-select">
                    <span class="sr-only">Wilayah</span>
                    <input type="search" name="wilayah" value="{{ request('wilayah') }}" placeholder="Wilayah / alamat">
                </label>
                <button class="button button-primary button-small" type="submit">Filter</button>
                @if (request()->hasAny(['q', 'kategori', 'status', 'wilayah']))
                    <a class="clear-filters" href="{{ route('laporan.index') }}">Hapus</a>
                @endif
            </form>

            <div class="report-list">
                @forelse ($laporans as $laporan)
                    <article class="report-card">
                        <div class="report-card-main">
                            <div class="report-meta">
                                <span class="category-pill category-{{ $laporan->kategori?->warna ?? 'teal' }}">{{ $laporan->kategori?->nama ?? 'Umum' }}</span>
                                <span class="status-pill status-{{ $laporan->status }}">{{ \App\Models\Laporan::STATUSES[$laporan->status] ?? $laporan->status }}</span>
                                <span class="report-time">{{ $laporan->created_at->format('d M Y') }}</span>
                            </div>
                            <a class="report-title" href="{{ route('laporan.show', $laporan->ticket_number) }}">{{ $laporan->judul }}</a>
                            <p class="report-excerpt">{{ \Illuminate\Support\Str::limit($laporan->deskripsi, 150) }}</p>
                            <div class="report-footer">
                                <span class="report-location"><span aria-hidden="true">⌖</span> {{ \Illuminate\Support\Str::limit($laporan->lokasi ?? 'Lokasi belum dicantumkan', 62) }}</span>
                                <span class="report-agency">{{ $laporan->instansi?->nama ?? 'Menunggu penugasan' }}</span>
                            </div>
                        </div>
                        <div class="report-card-aside">
                            <span class="ticket-label">NOMOR TIKET</span>
                            <a class="ticket-number" href="{{ route('laporan.show', $laporan->ticket_number) }}">{{ $laporan->ticket_number }}</a>
                            <span class="support-count"><span aria-hidden="true">♡</span> {{ number_format($laporan->dukungan_count) }} dukungan</span>
                            <a class="report-open" href="{{ route('laporan.show', $laporan->ticket_number) }}" aria-label="Lihat laporan {{ $laporan->judul }}">↗</a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="empty-icon">⌕</span>
                        <h3>Belum ada laporan yang cocok</h3>
                        <p>Coba ubah kata kunci atau filter pencarianmu.</p>
                        <a class="text-link" href="{{ route('laporan.index') }}">Tampilkan semua laporan</a>
                    </div>
                @endforelse
            </div>
            <div class="pagination-wrap">{{ $laporans->links() }}</div>
        </div>

        <aside class="right-column">
            <div class="panel map-preview-panel">
                <div class="panel-heading">
                    <div><span class="eyebrow">TERSEBAR DI SEKITAR</span><h3>Peta laporan</h3></div>
                    <a class="icon-button icon-button-small" href="{{ route('peta') }}" aria-label="Buka peta">↗</a>
                </div>
                <div class="mini-map">
                    <span class="map-road road-a"></span><span class="map-road road-b"></span><span class="map-road road-c"></span>
                    <span class="map-water"></span>
                    <i class="map-dot dot-one">⌖</i><i class="map-dot dot-two">⌖</i><i class="map-dot dot-three">⌖</i>
                    <span class="map-caption">Jelajahi sebaran pengaduan warga</span>
                </div>
                <a class="map-link" href="{{ route('peta') }}">Buka peta interaktif <span aria-hidden="true">→</span></a>
            </div>

            <div class="panel tracking-panel">
                <span class="eyebrow">PANTAU LAPORAN</span>
                <h3>Punya nomor tiket?</h3>
                <p class="muted">Lihat status terbaru tanpa harus masuk ke akun.</p>
                <form action="{{ route('laporan.track') }}" method="GET" class="tracking-form">
                    <label class="sr-only" for="ticket-number">Nomor tiket laporan</label>
                    <input id="ticket-number" name="ticket_number" placeholder="Contoh: EPR-26-ABC1234" required>
                    <button class="button button-primary button-wide" type="submit">Lacak pengaduan <span aria-hidden="true">→</span></button>
                </form>
            </div>

            <div class="panel tip-panel">
                <span class="tip-icon">✦</span>
                <div><strong>Suara kamu berarti</strong><p>Dukung laporan yang sama agar instansi dapat melihat masalah dengan prioritas lebih tinggi.</p></div>
            </div>
        </aside>
    </section>
@endsection
