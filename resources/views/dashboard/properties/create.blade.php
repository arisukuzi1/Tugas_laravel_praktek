@extends('layouts.app')

@section('title', 'Tambah properti — Maison Studio')

@section('content')
    <section class="dashboard-page container">
        <div class="dashboard-heading">
            <div>
                <a class="link-underline dashboard-back" href="{{ route('dashboard.properties.index') }}">← Kembali ke listing</a>
                <p class="eyebrow">New residence</p>
                <h1>Tambah <em>properti.</em></h1>
            </div>
        </div>
        @include('dashboard.properties._form', ['editing' => false])
    </section>
@endsection
