@extends('layouts.app')

@section('title', 'Private viewing — ' . $property->title)

@section('content')
    <section class="dashboard-page container">
        <div class="dashboard-heading">
            <div>
                <a class="link-underline dashboard-back" href="{{ route('properties.show', $property) }}">← Kembali ke detail penthouse</a>
                <p class="eyebrow">Maison / Private Viewing</p>
                <h1>Rencanakan <em>kunjungan.</em></h1>
            </div>
        </div>

        <form class="property-form" action="{{ route('viewings.store', $property) }}" method="POST">
            @csrf

            <div class="viewing-request-property">
                <img src="{{ $property->cover_image_url }}" alt="Foto {{ $property->title }}">
                <div>
                    <p class="eyebrow">{{ $property->location }}</p>
                    <h2>{{ $property->title }}</h2>
                    <p>{{ $property->formatted_price }}</p>
                </div>
            </div>

            <div class="form-grid">
                <label class="field">
                    <span>Nama lengkap</span>
                    <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" maxlength="120" autocomplete="name" required>
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" maxlength="255" autocomplete="email" required>
                    @error('email')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Nomor telepon / WhatsApp <small>(opsional)</small></span>
                    <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="32" autocomplete="tel">
                    @error('phone')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Tanggal kunjungan yang diinginkan</span>
                    <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}" required>
                    @error('preferred_date')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="field field--wide">
                    <span>Catatan untuk tim Maison <small>(opsional)</small></span>
                    <textarea name="message" rows="4" maxlength="1000" placeholder="Ceritakan waktu atau detail yang perlu kami ketahui.">{{ old('message') }}</textarea>
                    @error('message')<small class="field-error">{{ $message }}</small>@enderror
                </label>
            </div>

            @if ($errors->any())
                <div class="form-alert" role="alert">Periksa kembali kolom yang ditandai sebelum mengirim permintaan.</div>
            @endif

            <div class="form-actions">
                <button class="btn btn-fill" type="submit">Kirim permintaan viewing <span aria-hidden="true">↗</span></button>
                <a class="btn btn-border" href="{{ route('properties.show', $property) }}">Batal</a>
            </div>
        </form>
    </section>
@endsection