@extends('layouts.app')

@section('title', 'Maison Penthouse — Live above the ordinary')

@section('content')
    <section class="hero">
        <div class="container hero__grid">
            <div class="hero__copy">
                <p class="eyebrow reveal">A private collection · Jakarta</p>
                <h1 class="hero__title reveal" style="--reveal-delay: 80ms">
                    A higher<br>
                    <span>perspective</span><br>
                    on living.
                </h1>
                <p class="hero__script reveal" style="--reveal-delay: 150ms">Live above the ordinary.</p>
                <p class="hero__text reveal" style="--reveal-delay: 220ms">
                    Rumah bukan sekadar alamat. Ia adalah cara Anda memandang kota, dan bagaimana kota memandang Anda.
                </p>
                <div class="hero__actions reveal" style="--reveal-delay: 290ms">
                    <a class="btn btn-fill" href="#collection">Jelajahi koleksi <span aria-hidden="true">↗</span></a>
                    <a class="link-underline" href="#about">Kenali Maison</a>
                </div>
                <div class="hero__footnote reveal" style="--reveal-delay: 360ms">
                    <span class="fine-rule"></span>
                    <span>Curated residences for considered living</span>
                </div>
            </div>

            <div class="hero__visual reveal" style="--reveal-delay: 180ms">
                <figure class="hero-photo">
                    <img src="{{ asset('images/urban-oasis-penthouse.jpg') }}" alt="Penthouse dengan infinity pool dan panorama kota">
                    <span class="hero-photo__veil"></span>
                    <figcaption class="hero-photo__caption"><span>01 / 05</span><span>THE SKYLINE COLLECTION</span></figcaption>
                </figure>
                <div class="hero__seal"><span>JKT</span><strong>01</strong><small>PRIVATE<br>RESIDENCES</small></div>
            </div>
        </div>
        <div class="hero__bottom container">
            <span>01 — 05</span>
            <span class="hero__bottom-line"></span>
            <a href="#collection">Scroll to discover <span aria-hidden="true">↓</span></a>
        </div>
    </section>

        <section class="intro-band" id="philosophy">
        <div class="container intro-band__grid">
            <div class="intro-band__visual reveal">
                <figure class="point-view-photo">
                    <img src="{{ asset('images/maison-point-of-view.jpg') }}" alt="Interior penthouse kontemporer dengan jendela tinggi dan pemandangan kota">
                    <span class="point-view-photo__shade"></span>
                    <figcaption><span>MAISON / 02</span><span>A STUDY IN QUIET REFINEMENT</span></figcaption>
                </figure>
                <div class="point-view-seal" aria-hidden="true"><span>M</span><small>THE MAISON<br>POINT OF VIEW</small></div>
            </div>
            <div class="intro-band__copy reveal" style="--reveal-delay: 100ms">
                <p class="eyebrow">The Maison point of view</p>
                <h2>Discerning homes.<br><em>Distinctive lives.</em></h2>
                <p class="intro-band__text">Kami memilih hunian yang punya karakter, bukan sekadar angka. Setiap ruang dipertimbangkan dengan teliti, dipresentasikan dengan personal, dan dipilih untuk bertahan lama dalam ingatan.</p>
                <div class="intro-stats">
                    <div><strong>03</strong><span>Alamat pilihan</span></div>
                    <div><strong>24<span>h</span></strong><span>Private viewing</span></div>
                    <div><strong>01</strong><span>Personal advisor</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-maison section-pad" id="about">
        <div class="container about-maison__grid">
            <div class="about-maison__intro reveal">
                <p class="eyebrow">Kenali Maison</p>
                <h2>Ruang yang dipilih<br>untuk <em>hidup sepenuhnya.</em></h2>
                <p class="about-maison__lead">Maison Penthouse adalah koleksi hunian pilihan bagi mereka yang ingin tinggal dekat dengan denyut kota, sambil tetap memiliki ruang untuk menikmati hidup dengan tenang.</p>
                <a class="btn btn-border" href="#collection">Temukan koleksi <span aria-hidden="true">↗</span></a>
            </div>
            <div class="about-maison__details reveal" style="--reveal-delay: 120ms">
                <p class="eyebrow">A more considered way home</p>
                <p class="about-maison__text">Kami mempertemukan arsitektur, lokasi, dan rasa nyaman dalam satu pilihan yang terasa personal. Setiap listing disajikan dengan informasi yang jelas agar Anda dapat mengenali karakternya sebelum melangkah lebih jauh.</p>
                <div class="about-maison__values">
                    <article>
                        <span>01</span>
                        <div><h3>Kurasi berkarakter</h3><p>Hunian dipilih karena kualitas ruang, detail, dan hubungan istimewanya dengan kota.</p></div>
                    </article>
                    <article>
                        <span>02</span>
                        <div><h3>Pendekatan personal</h3><p>Setiap pencarian dimulai dari cara Anda ingin menjalani hari, bukan sekadar daftar spesifikasi.</p></div>
                    </article>
                    <article>
                        <span>03</span>
                        <div><h3>Ruang untuk menetap</h3><p>Kami mengutamakan rumah yang terasa tepat hari ini dan tetap berarti untuk waktu yang panjang.</p></div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <section class="collection section-pad" id="collection">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">The current collection</p>
                    <h2>Elevated <em>addresses.</em></h2>
                </div>
                <p class="section-heading__aside">Sebuah pilihan kecil dari rumah-rumah<br>yang layak untuk ditemukan.</p>
            </div>

            @if ($properties->isEmpty())
                <div class="empty-state">
                    <p class="eyebrow">Koleksi sedang disiapkan</p>
                    <h3>Alamat istimewa akan segera hadir.</h3>
                    <p>Masuk ke Studio untuk menambahkan properti pertama Anda.</p>
                    <a class="btn btn-border" href="{{ route('register') }}">Mulai dari Studio</a>
                </div>
            @else
                <div class="property-grid">
                    @foreach ($properties as $property)
                        <article class="property-card reveal" style="--reveal-delay: {{ ($loop->index % 3) * 90 }}ms">
                            <a class="property-card__visual" href="{{ route('properties.show', ['property' => $property->slug]) }}" aria-label="Lihat {{ $property->title }}">
                                <img class="property-card__photo" src="{{ $property->cover_image_url }}" alt="Foto {{ $property->title }}">
                                <span class="property-card__veil"></span>
                                <span class="property-card__tag">{{ $property->is_featured ? 'MAISON SELECTION' : 'PRIVATE LISTING' }}</span>
                                <span class="property-card__open" aria-hidden="true">↗</span>
                                <span class="property-card__counter">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} <i>/ {{ str_pad((string) $properties->count(), 2, '0', STR_PAD_LEFT) }}</i></span>
                            </a>
                            <div class="property-card__body">
                                <div class="property-card__topline">
                                    <span class="eyebrow">{{ $property->location }}</span>
                                    <span class="property-card__spec">{{ $property->area_sqm }} m²</span>
                                </div>
                                <h3><a href="{{ route('properties.show', ['property' => $property->slug]) }}">{{ $property->title }}</a></h3>
                                <p class="property-card__excerpt">{{ $property->excerpt }}</p>
                                <div class="property-card__bottom">
                                    <strong>{{ $property->formatted_price }}</strong>
                                    <span>{{ $property->bedrooms }} bed <i>·</i> {{ $property->bathrooms }} bath</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="collection-foot">
                <span class="fine-rule"></span>
                <span>More than a view. A point of view.</span>
                <a class="btn-slide" href="{{ route('register') }}">Kelola koleksi <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="closing-note">
        <div class="container closing-note__inner">
            <p class="eyebrow">Your next chapter starts here</p>
            <h2>Come home to<br><em>something rare.</em></h2>
            <a class="btn btn-lift" href="{{ route('register') }}">Bergabung dengan Maison <span aria-hidden="true">↗</span></a>
            <span class="closing-note__ornament" aria-hidden="true">M</span>
        </div>
    </section>
@endsection
