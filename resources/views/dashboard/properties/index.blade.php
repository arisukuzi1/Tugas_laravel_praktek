@extends('layouts.app')

@section('title', 'Listing properti — Maison Studio')

@section('content')
    <section class="dashboard-page container">
        <div class="dashboard-heading">
            <div>
                <a class="link-underline dashboard-back" href="{{ route('dashboard.index') }}">← Kembali ke studio</a>
                <p class="eyebrow">Portfolio management</p>
                <h1>Listing <em>properti.</em></h1>
            </div>
            <a class="btn btn-fill" href="{{ route('dashboard.properties.create') }}">Tambah properti <span aria-hidden="true">＋</span></a>
        </div>

        <div class="dashboard-list dashboard-list--all">
            @forelse ($properties as $property)
                <article class="dashboard-row">
                    <div class="dashboard-row__thumb"><img src="{{ $property->cover_image_url }}" alt=""></div>
                    <div class="dashboard-row__title"><strong>{{ $property->title }}</strong><span>{{ $property->location }} · {{ $property->area_sqm }} m²</span></div>
                    <span class="status-pill status-pill--{{ $property->status }}">{{ $property->status === 'published' ? 'Published' : 'Draft' }}</span>
                    <strong class="dashboard-row__price">{{ $property->formatted_price }}</strong>
                    <div class="dashboard-row__actions">
                        <a class="btn btn-border btn-small" href="{{ route('dashboard.properties.edit', $property) }}">Edit</a>
                        <form action="{{ route('dashboard.properties.destroy', $property) }}" method="POST" data-confirm="Hapus listing {{ $property->title }}?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty-state empty-state--compact">
                    <h3>Belum ada properti di ruang Anda.</h3>
                    <p>Listing yang Anda tambahkan akan muncul di sini.</p>
                    <a class="btn btn-border" href="{{ route('dashboard.properties.create') }}">Tambah properti</a>
                </div>
            @endforelse
        </div>

        <div class="pagination-wrap">{{ $properties->links() }}</div>
    </section>
@endsection
