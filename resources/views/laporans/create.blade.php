@extends('layouts.app')

@section('title', 'Buat pengaduan')

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('laporan.index') }}">← Kembali ke beranda</a>
            <span class="eyebrow">SUARAKAN PERUBAHAN</span>
            <h1>Buat pengaduan</h1>
            <p class="muted">Ceritakan masalah dengan jelas agar petugas dapat menindaklanjuti lebih cepat.</p>
        </div>
        <span class="step-badge"><span>1</span> Isi laporan <i></i><span>2</span> Pantau status</span>
    </div>

    <form class="report-form" action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="honeypot" aria-hidden="true">
            <label for="report-website">Website</label>
            <input id="report-website" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="form-main">
            <section class="panel form-section">
                <div class="form-section-heading">
                    <span class="section-number">01</span>
                    <div><h2>Informasi pengaduan</h2><p>Jelaskan masalah yang ingin dilaporkan.</p></div>
                </div>
                <label class="field">
                    <span>Judul laporan <b>*</b></span>
                    <input name="judul" value="{{ old('judul') }}" maxlength="150" placeholder="Contoh: Lampu jalan mati di Jalan Melati" required>
                    <small>Buat judul singkat dan mudah dipahami.</small>
                </label>
                <div class="form-grid form-grid-two">
                    <label class="field">
                        <span>Kategori <b>*</b></span>
                        <select name="kategori_id" id="kategori" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" data-instansi="{{ $kategori->instansi?->nama ?? 'Instansi terkait' }}" @selected((string) old('kategori_id') === (string) $kategori->id)>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <div class="field">
                        <span>Instansi tujuan</span>
                        <div class="assigned-agency" id="assigned-agency"><span>↗</span> Ditentukan otomatis dari kategori</div>
                        <small>Pengaduan akan diteruskan ke instansi yang sesuai.</small>
                    </div>
                </div>
                <label class="field">
                    <span>Deskripsi <b>*</b></span>
                    <textarea name="deskripsi" rows="6" maxlength="10000" placeholder="Ceritakan kondisi, sejak kapan terjadi, dan dampaknya bagi warga..." required>{{ old('deskripsi') }}</textarea>
                    <small>Minimal 20 karakter. Jangan cantumkan data pribadi orang lain.</small>
                </label>
            </section>

            <section class="panel form-section">
                <div class="form-section-heading">
                    <span class="section-number">02</span>
                    <div><h2>Lokasi kejadian</h2><p>Masukkan alamat atau pilih titik pada peta.</p></div>
                </div>
                <label class="field">
                    <span>Alamat / patokan lokasi <b>*</b></span>
                    <input name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Jl. Melati No. 12, Kelurahan Sukamaju" required>
                </label>
                <div class="map-instructions"><span>⌖</span> Klik peta untuk menentukan titik lokasi yang lebih akurat.</div>
                <div id="location-map" class="map-canvas map-picker" aria-label="Pilih titik lokasi pengaduan pada peta"></div>
                <div class="form-grid form-grid-two coordinate-fields">
                    <label class="field">
                        <span>Latitude</span>
                        <input id="latitude" name="latitude" value="{{ old('latitude', '-6.2000000') }}" inputmode="decimal" required>
                    </label>
                    <label class="field">
                        <span>Longitude</span>
                        <input id="longitude" name="longitude" value="{{ old('longitude', '106.8166660') }}" inputmode="decimal" required>
                    </label>
                </div>
            </section>

            <section class="panel form-section">
                <div class="form-section-heading">
                    <span class="section-number">03</span>
                    <div><h2>Bukti pendukung</h2><p>Tambahkan foto atau video agar laporan lebih mudah diverifikasi.</p></div>
                </div>
                <label class="upload-box" for="foto">
                    <span class="upload-icon">↑</span>
                    <strong>Pilih foto atau video</strong>
                    <span>JPG, PNG, WEBP, MP4, MOV · maksimal 10 MB</span>
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,.mp4,.mov" hidden>
                </label>
                <p id="file-name" class="file-name">Belum ada berkas dipilih.</p>
            </section>
        </div>

        <aside class="form-aside">
            <div class="panel form-summary">
                <span class="eyebrow">SEBELUM DIKIRIM</span>
                <h3>Pastikan laporanmu</h3>
                <ul class="check-list">
                    <li><span>✓</span> Menjelaskan satu masalah dengan jelas</li>
                    <li><span>✓</span> Menyertakan lokasi yang tepat</li>
                    <li><span>✓</span> Tidak memuat informasi sensitif</li>
                </ul>
                <label class="anonymous-option">
                    <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous'))>
                    <span><strong>Kirim secara anonim</strong><small>Nama kamu tidak ditampilkan di halaman publik.</small></span>
                </label>
                <button class="button button-primary button-wide" type="submit">Kirim pengaduan <span aria-hidden="true">→</span></button>
                <p class="privacy-note">🔒 Identitas dan kontak tetap terlindungi.</p>
            </div>
            <div class="panel info-panel">
                <span class="info-icon">i</span>
                <div><strong>Setelah dikirim</strong><p>Kamu akan mendapat nomor tiket untuk memantau verifikasi dan tindak lanjut.</p></div>
            </div>
        </aside>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const categorySelect = document.querySelector('#kategori');
        const assignedAgency = document.querySelector('#assigned-agency');
        const latitudeInput = document.querySelector('#latitude');
        const longitudeInput = document.querySelector('#longitude');
        const fileInput = document.querySelector('#foto');
        const fileName = document.querySelector('#file-name');

        categorySelect?.addEventListener('change', () => {
            const agency = categorySelect.selectedOptions[0]?.dataset.instansi;
            assignedAgency.textContent = agency ? `↗ ${agency}` : '↗ Ditentukan otomatis dari kategori';
        });
        categorySelect?.dispatchEvent(new Event('change'));

        fileInput?.addEventListener('change', () => {
            fileName.textContent = fileInput.files?.[0]?.name ?? 'Belum ada berkas dipilih.';
        });

        if (window.L) {
            const map = L.map('location-map').setView([-6.2, 106.816666], 12);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);
            let marker = L.marker([Number(latitudeInput.value), Number(longitudeInput.value)]).addTo(map);

            map.on('click', (event) => {
                const { lat, lng } = event.latlng;
                latitudeInput.value = lat.toFixed(7);
                longitudeInput.value = lng.toFixed(7);
                marker.setLatLng(event.latlng);
            });
        }
    </script>
@endpush
