@extends('layouts.app')

@section('title', 'Verifikasi email')

@section('content')
    <section class="auth-layout auth-layout-single">
        <div class="auth-panel">
            <span class="eyebrow">SATU LANGKAH LAGI</span>
            <h1>Verifikasi emailmu</h1>
            <p class="muted">Kami mengirim tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Buka email tersebut untuk mengaktifkan fitur pengaduan.</p>
            <form class="form-stack" action="{{ route('verification.send') }}" method="POST">
                @csrf
                <button class="button button-primary button-wide" type="submit">Kirim ulang tautan verifikasi</button>
            </form>
            <form class="form-stack form-stack-compact" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-button" type="submit">Keluar dari akun</button>
            </form>
        </div>
    </section>
@endsection
