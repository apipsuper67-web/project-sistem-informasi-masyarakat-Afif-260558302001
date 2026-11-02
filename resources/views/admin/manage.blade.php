@extends('layouts.app')

@section('title', 'Kelola data')

@section('content')
    <div class="page-heading page-heading-row">
        <div><span class="eyebrow">PANEL ADMINISTRATOR</span><h1>Kelola data</h1><p class="muted">Atur instansi, kategori pengaduan, dan peran petugas.</p></div>
        <a class="button button-outline" href="{{ route('dashboard') }}">← Dashboard</a>
    </div>

    <div class="admin-grid">
        <section class="panel admin-form-panel">
            <span class="eyebrow">DATA INSTANSI</span><h2>Tambah instansi</h2>
            <form class="form-stack" action="{{ route('admin.instansi.store') }}" method="POST">
                @csrf
                <label class="field"><span>Nama instansi</span><input name="nama" maxlength="150" placeholder="Contoh: Dinas Kesehatan" required></label>
                <label class="field"><span>Wilayah layanan</span><input name="wilayah" maxlength="150" placeholder="Seluruh wilayah"></label>
                <button class="button button-primary button-small" type="submit">Tambah instansi</button>
            </form>
        </section>
        <section class="panel admin-form-panel">
            <span class="eyebrow">DATA KATEGORI</span><h2>Tambah kategori</h2>
            <form class="form-stack" action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <label class="field"><span>Nama kategori</span><input name="nama" maxlength="100" placeholder="Contoh: Fasilitas umum" required></label>
                <label class="field"><span>Instansi penanggung jawab</span><select name="instansi_id" required><option value="">Pilih instansi</option>@foreach ($instansis as $instansi)<option value="{{ $instansi->id }}">{{ $instansi->nama }}</option>@endforeach</select></label>
                <label class="field"><span>Deskripsi</span><textarea name="deskripsi" rows="2" maxlength="1000" placeholder="Penjelasan singkat kategori"></textarea></label>
                <label class="field"><span>Warna label</span><select name="warna" required><option value="teal">Teal</option><option value="orange">Oranye</option><option value="amber">Kuning</option><option value="green">Hijau</option><option value="blue">Biru</option><option value="violet">Ungu</option></select></label>
                <button class="button button-primary button-small" type="submit">Tambah kategori</button>
            </form>
        </section>
    </div>

    <section class="panel admin-list-panel">
        <div class="section-heading section-heading-compact"><div><span class="eyebrow">INSTANSI TERDAFTAR</span><h2>Instansi</h2></div><span class="timeline-count">{{ $instansis->count() }} instansi</span></div>
        <div class="admin-items">
            @foreach ($instansis as $instansi)
                <form class="admin-item admin-edit-form" action="{{ route('admin.instansi.update', $instansi) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <span class="admin-item-icon">⌂</span>
                    <label class="field"><span>Nama instansi</span><input name="nama" value="{{ $instansi->nama }}" required></label>
                    <label class="field"><span>Wilayah</span><input name="wilayah" value="{{ $instansi->wilayah }}"></label>
                    <span class="admin-item-count">{{ $instansi->kategoris_count }} kategori</span>
                    <button class="button button-outline button-small" type="submit">Simpan</button>
                </form>
            @endforeach
        </div>
    </section>

    <section class="panel admin-list-panel">
        <div class="section-heading section-heading-compact"><div><span class="eyebrow">KATEGORI PENGADUAN</span><h2>Kategori</h2></div><span class="timeline-count">{{ $kategoris->count() }} kategori</span></div>
        <div class="admin-items">
            @foreach ($kategoris as $kategori)
                <div class="admin-item">
                    <span class="category-dot category-dot-{{ $kategori->warna }}"></span>
                    <div class="admin-item-copy"><strong>{{ $kategori->nama }}</strong><small>{{ $kategori->instansi?->nama ?? 'Belum ada instansi' }}</small></div>
                    <span class="status-pill {{ $kategori->is_active ? 'status-selesai' : 'status-ditolak' }}">{{ $kategori->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    <form action="{{ route('admin.kategori.toggle', $kategori) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="button button-outline button-small" type="submit">{{ $kategori->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>

    <section class="panel admin-list-panel">
        <div class="section-heading section-heading-compact"><div><span class="eyebrow">AKSES PENGGUNA</span><h2>Pengguna & petugas</h2></div><span class="timeline-count">{{ number_format($penggunas->total()) }} akun</span></div>
        <div class="admin-items">
            @foreach ($penggunas as $pengguna)
                <form class="admin-item admin-user-form" action="{{ route('admin.pengguna.update', $pengguna) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($pengguna->name, 0, 1)) }}</span>
                    <div class="admin-item-copy"><strong>{{ $pengguna->name }}</strong><small>{{ $pengguna->email }}</small></div>
                    <label class="field"><span>Peran</span><select name="role">@foreach (['warga' => 'Warga', 'petugas' => 'Petugas', 'admin' => 'Admin'] as $role => $label)<option value="{{ $role }}" @selected($pengguna->role === $role)>{{ $label }}</option>@endforeach</select></label>
                    <label class="field"><span>Instansi petugas</span><select name="instansi_id"><option value="">—</option>@foreach ($instansis as $instansi)<option value="{{ $instansi->id }}" @selected($pengguna->instansi_id === $instansi->id)>{{ $instansi->nama }}</option>@endforeach</select></label>
                    <button class="button button-outline button-small" type="submit">Simpan</button>
                </form>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $penggunas->links() }}</div>
    </section>
@endsection
