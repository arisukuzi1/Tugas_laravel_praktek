@extends('layouts.app')

@section('title', 'Studio — Maison Penthouse')

@section('content')
    <section class="dashboard-page container">
        @if ($isAdmin)
            <div class="dashboard-heading">
                <div>
                    <p class="eyebrow">Maison administration</p>
                    <h1>Selamat datang,<br><em>{{ auth()->user()->name }}</em></h1>
                </div>
                <a class="btn btn-fill" href="{{ route('dashboard.properties.create') }}">Tambah properti <span aria-hidden="true">＋</span></a>
            </div>

            <div class="dashboard-stats">
                <article class="stat-card"><span class="eyebrow">Semua listing</span><strong>{{ $stats['total'] }}</strong><span class="stat-card__note">di koleksi Maison</span></article>
                <article class="stat-card"><span class="eyebrow">Dipublikasikan</span><strong>{{ $stats['published'] }}</strong><span class="stat-card__note">terlihat di koleksi</span></article>
                <article class="stat-card"><span class="eyebrow">Draft</span><strong>{{ $stats['drafts'] }}</strong><span class="stat-card__note">belum ditampilkan</span></article>
            </div>

            <div class="dashboard-section-head">
                <div><p class="eyebrow">Portfolio management</p><h2>Listing terbaru</h2></div>
                <a class="link-underline" href="{{ route('dashboard.properties.index') }}">Kelola semua <span aria-hidden="true">↗</span></a>
            </div>

            <div class="dashboard-list">
                @forelse ($properties as $property)
                    <article class="dashboard-row">
                        <div class="dashboard-row__thumb"><img src="{{ $property->cover_image_url }}" alt=""></div>
                        <div class="dashboard-row__title"><strong>{{ $property->title }}</strong><span>{{ $property->location }}</span></div>
                        <span class="status-pill status-pill--{{ $property->status }}">{{ $property->status === 'published' ? 'Published' : 'Draft' }}</span>
                        <strong class="dashboard-row__price">{{ $property->formatted_price }}</strong>
                        <a class="icon-link" href="{{ route('dashboard.properties.edit', $property) }}" aria-label="Edit {{ $property->title }}">↗</a>
                    </article>
                @empty
                    <div class="empty-state empty-state--compact">
                        <h3>Belum ada properti.</h3>
                        <p>Tambahkan listing pertama ke koleksi Maison.</p>
                        <a class="btn btn-border" href="{{ route('dashboard.properties.create') }}">Tambah properti</a>
                    </div>
                @endforelse
            </div>
        @else
            <div class="dashboard-heading">
                <div>
                    <p class="eyebrow">Maison private studio</p>
                    <h1>Guest <em>relations.</em></h1>
                </div>
                <span class="dashboard-viewing-count">{{ $viewingRequestCount }} permintaan</span>
            </div>

            <div class="dashboard-section-head">
                <div><p class="eyebrow">Permintaan terbaru</p><h2>Private viewing</h2></div>
            </div>
            <div class="dashboard-list dashboard-viewing-list">
                @forelse ($viewingRequests as $viewingRequest)
                    <article class="dashboard-viewing-row">
                        <div class="dashboard-viewing-row__property">
                            <strong>{{ $viewingRequest->property->title }}</strong>
                            <span>{{ $viewingRequest->property->location }}</span>
                        </div>
                        <div class="dashboard-viewing-row__guest">
                            <strong>{{ $viewingRequest->name }}</strong>
                            <a href="mailto:{{ $viewingRequest->email }}">{{ $viewingRequest->email }}</a>
                            @if ($viewingRequest->phone)
                                <span>{{ $viewingRequest->phone }}</span>
                            @endif
                        </div>
                        <div class="dashboard-viewing-row__date">
                            <small>Tanggal pilihan</small>
                            <strong>{{ $viewingRequest->preferred_date->format('d M Y') }}</strong>
                        </div>
                        <span class="status-pill">Menunggu konfirmasi Maison</span>
                    </article>
                @empty
                    <div class="empty-state empty-state--compact">
                        <h3>Belum ada permintaan viewing.</h3>
                        <p>Permintaan baru akan tampil otomatis di sini.</p>
                    </div>
                @endforelse
            </div>
        @endif
    </section>
@endsection