@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <section class="auth-layout">
        <div class="auth-panel">
            <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
            <h1>Masuk ke akunmu</h1>
            <p class="muted">Lanjutkan memantau laporan dan kabar terbaru dari lingkunganmu.</p>

            <form class="form-stack" action="{{ route('login') }}" method="POST">
                @csrf
                <div class="honeypot" aria-hidden="true">
                    <label for="login-website">Website</label>
                    <input id="login-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <label class="field">
                    <span>Email atau nomor ponsel</span>
                    <input type="text" name="identifier" value="{{ old('identifier') }}" autocomplete="username" placeholder="nama@email.com / 08xx" required autofocus>
                    @error('identifier')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Kata sandi</span>
                    <input type="password" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                    @error('password')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="check-row">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya di perangkat ini</span>
                </label>
                <button class="button button-primary button-wide" type="submit">Masuk ke E-Report <span aria-hidden="true">→</span></button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai warga</a></p>
        </div>
        <div class="auth-aside">
            <div class="auth-art">
                <span class="art-sun"></span><span class="art-building art-building-one"></span><span class="art-building art-building-two"></span>
                <span class="art-plant">✳</span><span class="art-pin">⌖</span>
            </div>
            <div>
                <span class="eyebrow eyebrow-light">BERSAMA MEMBANGUN KOTA</span>
                <h2>Satu laporan kecil, dampak besar untuk semua.</h2>
                <p>Suaramu membantu pemerintah melihat, memahami, dan menyelesaikan masalah yang ada di sekitar kita.</p>
            </div>
            <div class="auth-aside-footer"><span>●</span> Transparan · Terpantau · Terpercaya</div>
        </div>
    </section>
@endsection
