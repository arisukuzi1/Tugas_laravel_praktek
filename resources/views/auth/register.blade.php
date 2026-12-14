@extends('layouts.app')

@section('title', 'Buat akun — Maison Penthouse')

@section('content')
    <section class="auth-page container">
        <div class="auth-card">
            <div class="auth-card__copy">
                <p class="eyebrow">Join the collection</p>
                <h1>Create your<br><em>Maison account.</em></h1>
                <p>Daftar untuk mengelola listing penthouse Anda.</p>

                <form class="form-stack" action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <label class="field">
                        <span>Nama lengkap</span>
                        <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="80" required autofocus>
                        @error('name')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>Email address</span>
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="160" required>
                        @error('email')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>Password <small>(min. 8 karakter)</small></span>
                        <input type="password" name="password" autocomplete="new-password" minlength="8" required>
                        @error('password')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>Konfirmasi password</span>
                        <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                    </label>
                    <button class="btn btn-fill btn-block" type="submit">Buat akun <span aria-hidden="true">↗</span></button>
                </form>

                <p class="auth-switch">Sudah punya akun? <a class="link-underline" href="{{ route('login') }}">Masuk</a></p>
            </div>
            <aside class="auth-card__visual">
                <img class="auth-card__photo" src="{{ asset('images/urban-oasis-penthouse.jpg') }}" alt="">
                <span class="auth-card__shade"></span>
                <div class="auth-art-caption"><span>MAISON / PRIVATE COLLECTION</span><strong>Your next<br>chapter starts here.</strong></div>
            </aside>
        </div>
    </section>
@endsection
