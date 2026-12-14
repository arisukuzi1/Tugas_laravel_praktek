@extends('layouts.app')

@section('title', 'Profil — Maison Penthouse')

@section('content')
    <section class="dashboard-page container">
        <div class="dashboard-heading">
            <div>
                <a class="link-underline dashboard-back" href="{{ route('dashboard.index') }}">← Kembali ke studio</a>
                <p class="eyebrow">Account settings · {{ auth()->user()->role }}</p>
                <h1>Profil <em>Anda.</em></h1>
            </div>
        </div>

        <form class="property-form profile-form" action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')
            <p class="eyebrow">Informasi profil</p>
            <div class="form-grid">
                <label class="field">
                    <span>Nama</span>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="80" autocomplete="name" required>
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" maxlength="160" autocomplete="email" required>
                    @error('email')<small class="field-error">{{ $message }}</small>@enderror
                </label>
            </div>
            <div class="form-actions">
                <button class="btn btn-fill" type="submit">Simpan profil <span aria-hidden="true">↗</span></button>
            </div>
        </form>

        <form class="property-form profile-form" action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')
            <p class="eyebrow">Keamanan akun</p>
            <div class="form-grid">
                <label class="field field--wide">
                    <span>Kata sandi saat ini</span>
                    <input type="password" name="current_password" autocomplete="current-password" required>
                    @error('current_password')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Kata sandi baru</span>
                    <input type="password" name="password" minlength="8" autocomplete="new-password" required>
                    @error('password')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Ulangi kata sandi baru</span>
                    <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                </label>
            </div>
            <div class="form-actions">
                <button class="btn btn-border" type="submit">Ubah kata sandi <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    </section>
@endsection