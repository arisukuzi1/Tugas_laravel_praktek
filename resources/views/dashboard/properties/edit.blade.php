@extends('layouts.app')

@section('title', 'Edit ' . $property->title . ' — Maison Studio')

@section('content')
    <section class="dashboard-page container">
        <div class="dashboard-heading">
            <div>
                <a class="link-underline dashboard-back" href="{{ route('dashboard.properties.index') }}">← Kembali ke listing</a>
                <p class="eyebrow">Residence details</p>
                <h1>Edit <em>properti.</em></h1>
            </div>
        </div>
        @include('dashboard.properties._form', ['editing' => true])
    </section>
@endsection
