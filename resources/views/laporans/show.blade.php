@extends('layouts.app')

@section('title', $laporan->judul)

@section('content')
    <div class="detail-topline">
        <a class="back-link" href="{{ route('laporan.index') }}">← Semua pengaduan</a>
        <span class="ticket-chip"><span>NOMOR TIKET</span><strong>{{ $laporan->ticket_number }}</strong></span>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <article class="panel detail-article">
                <div class="report-meta">
                    <span class="category-pill category-{{ $laporan->kategori?->warna ?? 'teal' }}">{{ $laporan->kategori?->nama ?? 'Umum' }}</span>
                    <span class="status-pill status-{{ $laporan->status }}">{{ \App\Models\Laporan::STATUSES[$laporan->status] ?? $laporan->status }}</span>
                    <span class="report-time">{{ $laporan->created_at->format('d M Y · H:i') }}</span>
                </div>
                <h1 class="detail-title">{{ $laporan->judul }}</h1>
                <div class="detail-author">
                    <span class="avatar avatar-small">{{ $laporan->is_anonymous ? '?' : mb_strtoupper(mb_substr($laporan->pelapor?->name ?? 'W', 0, 1)) }}</span>
                    <span><strong>{{ $laporan->is_anonymous ? 'Warga anonim' : ($laporan->pelapor?->name ?? 'Warga') }}</strong><small>Pelapor · {{ $laporan->created_at->diffForHumans() }}</small></span>
                </div>
                <div class="detail-description">{{ $laporan->deskripsi }}</div>

                @if ($laporan->foto)
                    @php($extension = strtolower(pathinfo($laporan->foto, PATHINFO_EXTENSION)))
                    <div class="report-attachment">
                        @if (in_array($extension, ['mp4', 'mov'], true))
                            <video controls preload="metadata" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($laporan->foto) }}">
                                Browser Anda tidak mendukung video.
                            </video>
                        @else
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($laporan->foto) }}" alt="Bukti laporan {{ $laporan->judul }}" loading="lazy">
                        @endif
                    </div>
                @endif

                <div class="detail-location">
                    <span class="location-pin">⌖</span>
                    <div><span class="eyebrow">LOKASI KEJADIAN</span><strong>{{ $laporan->lokasi ?? 'Lokasi belum dicantumkan' }}</strong></div>
                    @if ($laporan->latitude && $laporan->longitude)
                        <a class="text-link" href="https://www.openstreetmap.org/?mlat={{ $laporan->latitude }}&mlon={{ $laporan->longitude }}#map=17/{{ $laporan->latitude }}/{{ $laporan->longitude }}" target="_blank" rel="noopener noreferrer">Buka peta ↗</a>
                    @endif
                </div>
            </article>

            <section class="panel timeline-panel">
                <div class="section-heading section-heading-compact">
                    <div><span class="eyebrow">TRANSPARANSI TINDAK LANJUT</span><h2>Riwayat pengaduan</h2></div>
                    <span class="timeline-count">{{ $laporan->riwayatStatuses->count() }} pembaruan</span>
                </div>
                <div class="timeline">
                    @forelse ($laporan->riwayatStatuses as $riwayat)
                        <article class="timeline-item">
                            <span class="timeline-marker {{ $loop->first ? 'timeline-marker-current' : '' }}"></span>
                            <div class="timeline-body">
                                <div class="timeline-heading">
                                    <strong>{{ \App\Models\Laporan::STATUSES[$riwayat->status] ?? $riwayat->status }}</strong>
                                    <time>{{ $riwayat->created_at->format('d M Y · H:i') }}</time>
                                </div>
                                @if ($riwayat->catatan)
                                    <p>{{ $riwayat->catatan }}</p>
                                @endif
                                @if ($riwayat->petugas?->role === 'petugas')
                                    <span class="timeline-by">Diperbarui oleh petugas instansi</span>
                                @elseif ($riwayat->petugas?->role === 'admin')
                                    <span class="timeline-by">Diperbarui oleh administrator</span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="muted">Riwayat tindak lanjut belum tersedia.</p>
                    @endforelse
                </div>
            </section>

            <section class="panel reviews-panel">
                <div class="section-heading section-heading-compact">
                    <div><span class="eyebrow">CERITA WARGA</span><h2>Penilaian & ulasan</h2></div>
                    <span class="review-average">★ {{ number_format((float) $laporan->ulasan->avg('rating'), 1) }}</span>
                </div>
                @if (auth()->check() && auth()->user()->role === 'warga' && $laporan->status === 'selesai' && ! $ulasanSaya)
                    <form class="review-form" action="{{ route('laporan.ulasan', $laporan) }}" method="POST">
                        @csrf
                        <label class="field">
                            <span>Bagaimana penanganan laporan ini?</span>
                            <select name="rating" required>
                                <option value="">Pilih penilaian</option>
                                <option value="5">5 — Sangat baik</option>
                                <option value="4">4 — Baik</option>
                                <option value="3">3 — Cukup</option>
                                <option value="2">2 — Kurang</option>
                                <option value="1">1 — Sangat kurang</option>
                            </select>
                        </label>
                        <label class="field">
                            <span>Ulasan (opsional)</span>
                            <textarea name="komentar" rows="3" maxlength="1000" placeholder="Ceritakan pengalamanmu..."></textarea>
                        </label>
                        <button class="button button-primary button-small" type="submit">Kirim penilaian</button>
                    </form>
                @elseif ($ulasanSaya)
                    <div class="review-own"><strong>Penilaianmu: {{ $ulasanSaya->rating }}/5 ★</strong><p>{{ $ulasanSaya->komentar ?: 'Terima kasih sudah memberikan penilaian.' }}</p></div>
                @endif
                <div class="review-list">
                    @forelse ($laporan->ulasan as $ulasan)
                        <article class="review-item">
                            <span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($ulasan->user?->name ?? 'W', 0, 1)) }}</span>
                            <div><strong>{{ $ulasan->user?->name ?? 'Warga' }} <span class="review-stars">{{ str_repeat('★', $ulasan->rating) }}</span></strong><p>{{ $ulasan->komentar ?: 'Tidak ada catatan tambahan.' }}</p></div>
                        </article>
                    @empty
                        <p class="muted">Belum ada ulasan untuk laporan ini.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="detail-aside">
            <div class="panel status-panel">
                <span class="eyebrow">STATUS TERKINI</span>
                <div class="status-highlight status-{{ $laporan->status }}"><span>●</span>{{ \App\Models\Laporan::STATUSES[$laporan->status] ?? $laporan->status }}</div>
                <p>{{ $laporan->statusDescription() }}</p>
                <div class="agency-card">
                    <span class="agency-icon">⌂</span>
                    <div><small>DITANGANI OLEH</small><strong>{{ $laporan->instansi?->nama ?? 'Menunggu penugasan' }}</strong></div>
                </div>
                <div class="ticket-copy"><span>Nomor tiket</span><strong>{{ $laporan->ticket_number }}</strong></div>
                @auth
                    @if (auth()->user()->role === 'warga')
                        <form action="{{ route('laporan.dukungan', $laporan) }}" method="POST">
                            @csrf
                            <button class="button {{ $sudahMendukung ? 'button-outline' : 'button-primary' }} button-wide" type="submit">
                                {{ $sudahMendukung ? '♥ Batalkan dukungan' : '♡ Dukung laporan' }} <span>· {{ number_format($laporan->dukungan_count) }}</span>
                            </button>
                        </form>
                    @else
                        <div class="support-count support-count-large">♡ {{ number_format($laporan->dukungan_count) }} warga mendukung</div>
                    @endif
                @else
                    <a class="button button-outline button-wide" href="{{ route('login') }}">Masuk untuk mendukung</a>
                    <div class="support-count support-count-large">♡ {{ number_format($laporan->dukungan_count) }} dukungan warga</div>
                @endauth
            </div>

            @if ($canManage && count($statusBerikutnya) > 0)
                <div class="panel staff-action-panel">
                    <span class="eyebrow">PANEL PETUGAS</span>
                    <h3>Perbarui tindak lanjut</h3>
                    <form class="form-stack" action="{{ route('petugas.laporan.status', $laporan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label class="field">
                            <span>Status berikutnya</span>
                            <select name="status" required>
                                @foreach ($statusBerikutnya as $status => $label)
                                    <option value="{{ $status }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="field">
                            <span>Catatan untuk warga</span>
                            <textarea name="catatan" rows="3" maxlength="2000" placeholder="Jelaskan tindakan atau alasan penolakan..."></textarea>
                        </label>
                        <button class="button button-primary button-wide" type="submit">Simpan pembaruan</button>
                    </form>
                </div>
            @endif

            <div class="panel privacy-card">
                <span class="privacy-icon">◈</span>
                <strong>Privasi warga terjaga</strong>
                <p>{{ $laporan->is_anonymous ? 'Pelapor memilih untuk tidak menampilkan identitasnya di halaman publik.' : 'Informasi kontak pribadi pelapor tidak ditampilkan di halaman publik.' }}</p>
            </div>
        </aside>
    </div>
@endsection
