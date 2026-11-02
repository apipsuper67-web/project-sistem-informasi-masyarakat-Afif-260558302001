@extends('layouts.app')

@section('title', 'Peta pengaduan')

@section('content')
    <div class="page-heading page-heading-row">
        <div>
            <span class="eyebrow">SEBARAN ASPIRASI WARGA</span>
            <h1>Peta pengaduan</h1>
            <p class="muted">Jelajahi laporan berdasarkan titik lokasi dan lihat penanganannya.</p>
        </div>
        <a class="button button-primary" href="{{ route('laporan.index') }}">← Daftar laporan</a>
    </div>
    <section class="panel map-page-panel">
        <div class="map-toolbar">
            <span><i class="map-legend-dot"></i> {{ number_format(count($markers)) }} laporan memiliki titik lokasi</span>
            <span>Data lokasi ditampilkan sesuai laporan yang dibagikan warga.</span>
        </div>
        <div id="report-map" class="map-canvas map-full" aria-label="Peta interaktif sebaran laporan"></div>
        @if (count($markers) === 0)
            <div class="map-empty">Belum ada laporan publik dengan koordinat lokasi.</div>
        @endif
    </section>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        if (window.L) {
            const markers = {{ \Illuminate\Support\Js::from($markers) }};
            const map = L.map('report-map').setView([-2.5, 118], 5);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);

            const bounds = [];
            markers.forEach((item) => {
                const point = [item.latitude, item.longitude];
                bounds.push(point);
                const popup = document.createElement('a');
                popup.className = 'map-popup-link';
                popup.href = item.url;
                popup.textContent = `${item.judul} · ${item.kategori} · ${item.ticket}`;
                L.marker(point).addTo(map).bindPopup(popup);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [32, 32], maxZoom: 14 });
            }
        }
    </script>
@endpush
