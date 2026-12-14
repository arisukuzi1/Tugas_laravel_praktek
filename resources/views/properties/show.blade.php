@extends('layouts.app')

@section('title', $property->title . ' — Maison Penthouse')

@section('content')
    <section class="property-detail">
        <div class="container">
            <div class="detail-top">
                <a class="link-underline" href="{{ route('home') }}#collection">← Kembali ke koleksi</a>
                <span class="eyebrow">{{ $property->location }}</span>
            </div>

            <div class="detail-art">
                <img src="{{ $property->cover_image_url }}" alt="Foto {{ $property->title }}">
                <span class="detail-art__shade"></span>
                <div class="detail-art__label"><span>MAISON / {{ str_pad((string) $property->id, 2, '0', STR_PAD_LEFT) }}</span><span>PRIVATE RESIDENCE</span></div>
            </div>

            <div class="detail-grid">
                <div>
                    <p class="eyebrow">A residence by Maison</p>
                    <h1>{{ $property->title }}</h1>
                    <p class="detail-excerpt">{{ $property->excerpt }}</p>
                    <div class="detail-description">{{ $property->description }}</div>
                </div>
                <aside class="detail-aside">
                    <span class="eyebrow">Asking price</span>
                    <strong class="detail-price">{{ $property->formatted_price }}</strong>
                    <div class="detail-specs">
                        <div><span>Bedrooms</span><strong>{{ $property->bedrooms }}</strong></div>
                        <div><span>Bathrooms</span><strong>{{ $property->bathrooms }}</strong></div>
                        <div><span>Interior</span><strong>{{ $property->area_sqm }} m²</strong></div>
                    </div>
                    <a class="btn btn-fill btn-block" href="{{ route('viewings.create', $property) }}">Request a private viewing <span aria-hidden="true">↗</span></a>
                    <p class="detail-note">Our property collection can be managed securely in the Maison Studio.</p>
                </aside>
            </div>
        </div>
    </section>
@endsection
