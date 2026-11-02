@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <section class="auth-layout">
        <div class="auth-panel">
            <span class="eyebrow">GABUNG BERSAMA WARGA</span>
            <h1>Buat akun E-Report</h1>
            <p class="muted">Daftar sekali untuk mengirim laporan dan mengikuti perkembangannya.</p>

            <form class="form-stack" action="{{ route('register') }}" method="POST">
                @csrf
                <div class="honeypot" aria-hidden="true">
                    <label for="register-website">Website</label>
                    <input id="register-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <label class="field">
                    <span>Nama lengkap</span>
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama sesuai identitas" required>
                </label>
                <label class="field">
                    <span>Email aktif</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
                </label>
                <label class="field">
                    <span>Nomor ponsel</span>
                    <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xx xxxx xxxx" required>
                    <small>Nomor ponsel disimpan terenkripsi dan dipakai untuk masuk.</small>
                </label>
                <div class="form-grid form-grid-two">
                    <label class="field">
                        <span>Kata sandi</span>
                        <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
                    </label>
                    <label class="field">
                        <span>Ulangi kata sandi</span>
                        <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi" required>
                    </label>
                </div>
                <button class="button button-primary button-wide" type="submit">Buat akun <span aria-hidden="true">→</span></button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
        <div class="auth-aside">
            <div class="auth-art">
                <span class="art-sun"></span><span class="art-building art-building-one"></span><span class="art-building art-building-two"></span>
                <span class="art-plant">✳</span><span class="art-pin">⌖</span>
            </div>
            <div>
                <span class="eyebrow eyebrow-light">KOTA YANG LEBIH BAIK</span>
                <h2>Mulai dari lingkungan yang paling dekat.</h2>
                <p>Setiap laporan yang jelas dan terverifikasi membantu instansi terkait menentukan prioritas.</p>
            </div>
            <div class="auth-aside-footer"><span>●</span> Gratis untuk seluruh warga</div>
        </div>
    </section>
@endsection
