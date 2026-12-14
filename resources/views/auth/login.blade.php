@extends('layouts.app')

@section('title', 'Masuk — Maison Penthouse')

@section('content')
    <section class="auth-page container">
        <div class="auth-card">
            <div class="auth-card__copy">
                <p class="eyebrow">Welcome back to Maison</p>
                <h1>Enter your<br><em>private studio.</em></h1>
                <p>Kelola koleksi dan detail hunian Anda dengan tenang.</p>

                <form class="form-stack" action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <label class="field">
                        <span>Email address</span>
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                        @error('email')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>Password</span>
                        <input type="password" name="password" autocomplete="current-password" required>
                        @error('password')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="check-field">
                        <input type="checkbox" name="remember" value="1">
                        <span>Keep me signed in</span>
                    </label>
                    <button class="btn btn-fill btn-block" type="submit">Masuk ke Studio <span aria-hidden="true">↗</span></button>
                </form>

                <p class="auth-switch">Belum punya akun? <a class="link-underline" href="{{ route('register') }}">Daftar di sini</a></p>
            </div>
            <aside class="auth-card__visual">
                <img class="auth-card__photo" src="{{ asset('images/skyline-pool-dusk.jpg') }}" alt="">
                <span class="auth-card__shade"></span>
                <div class="auth-art-caption"><span>MAISON / PRIVATE COLLECTION</span><strong>A place<br>above it all.</strong></div>
            </aside>
        </div>
    </section>
@endsection
