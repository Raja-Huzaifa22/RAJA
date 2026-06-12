@extends('Layouts.app')

@section('content')

<!-- HERO -->
<section class="about-hero">
    <div class="overlay text-center">
        <h1 class="hover-glow">About Raja Fragrances</h1>
        <p class="hover-fade">Luxury Crafted In Every Drop</p>
    </div>
</section>

<!-- INTRO -->
<section class="container py-5">
    <h2 class="section-title hover-line">Our Story</h2>

    <div class="about-grid">

        <div class="about-img hover-zoom">
            <img src="{{ asset('images/High-end luxury perfume collection.png') }}" alt="">
        </div>

        <div class="about-text ">
            <h3>Who We Are</h3>
            <p>
                Raja Fragrances is a luxury perfume brand built on passion, elegance,
                and timeless fragrance artistry. Every bottle represents royalty and class.
            </p>

            <p>
                We carefully select premium oils from around the world to create long-lasting
                and unforgettable scents for men and women.
            </p>

            <button class="btn-anime hover-btn">Explore Collection</button>
        </div>

    </div>
</section>

<!-- MISSION -->
<section class="luxury-strip py-5">
    <div class="container text-center">

        <h2 class="section-title hover-line">Our Mission</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-box hover-card">
                    <h3>Quality First</h3>
                    <p>We never compromise on premium fragrance quality.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box hover-card">
                    <h3>Luxury Experience</h3>
                    <p>Every product is designed like a royal masterpiece.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box hover-card">
                    <h3>Customer Love</h3>
                    <p>We build trust through satisfaction and service.</p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- STORY LONG -->
<section class="container py-5">
    <h2 class="section-title hover-line">Journey of Raja Fragrances</h2>

    <div class="timeline">

        <div class="timeline-box hover-card">
            <h3>2022 - Start</h3>
            <p>We started with a small dream of luxury fragrance creation.</p>
        </div>

        <div class="timeline-box hover-card">
            <h3>2023 - Growth</h3>
            <p>We expanded our collection with premium Arabic inspired scents.</p>
        </div>

        <div class="timeline-box hover-card">
            <h3>2024 - Brand Rise</h3>
            <p>Raja Fragrances became a recognized luxury perfume name.</p>
        </div>

        <div class="timeline-box hover-card">
            <h3>2026 - Future</h3>
            <p>We aim to go international with royal fragrance identity.</p>
        </div>

    </div>
</section>


<section class="timeline-section">
    <div class="timeline-wrapper">

        <!-- {{-- Item 1: Text Left, Image Right --}} -->
        <div class="timeline-item" data-index="1">
            <div class="timeline-content left">
                <div class="timeline-text">
                    <h3 class="timeline-title">The First Blueprint</h3>
                    <p class="timeline-desc">Van Dorn opens the flagship atelier on Rue Saint-Honoré, launching 'Obelisk', the house's first masculine fragrance.</p>
                </div>
            </div>
            <div class="timeline-node">
                <span class="node-number">24</span>
                <div class="node-dot"></div>
            </div>
            <div class="timeline-content right">
                <div class="timeline-image-wrap">
                    <img src="{{ asset('images/thefirst.png') }}" alt="" class="timeline-img">
                    <div class="img-overlay"></div>
                    <div class="img-border"></div>
                </div>
            </div>
        </div>

        <!-- {{-- Item 2: Image Left, Text Right --}} -->
        <div class="timeline-item reverse" data-index="2">
            <div class="timeline-content left">
                <div class="timeline-image-wrap">
                   <img src="{{ asset('images/huzaifa.png') }}" alt="" class="timeline-img">
                    <div class="img-overlay"></div>
                    <div class="img-border"></div>
                </div>
            </div>
            <div class="timeline-node">
                <span class="node-number">58</span>
                <div class="node-dot"></div>
            </div>
            <div class="timeline-content right">
                <div class="timeline-text">
                    <h3 class="timeline-title">The Modernist Shift</h3>
                    <p class="timeline-desc">Introduction of synthetic musk and ozonic notes, revolutionizing the clarity and 'air' within our compositions.</p>
                </div>
            </div>
        </div>

        <!-- {{-- Item 3: Text Left, Image Right --}} -->
        <div class="timeline-item" data-index="3">
            <div class="timeline-content left">
                <div class="timeline-text">
                    <h3 class="timeline-title">Global Expansion</h3>
                    <p class="timeline-desc">Monolith expands into New York and Tokyo, bringing the 'Architectural Scent' philosophy to a global élite.</p>
                </div>
            </div>
            <div class="timeline-node">
                <span class="node-number">99</span>
                <div class="node-dot"></div>
            </div>
            <div class="timeline-content right">
                <div class="timeline-image-wrap">
                    <img src="{{ asset('images/timeline3.png') }}" alt="" class="timeline-img">
                    <div class="img-overlay"></div>
                    <div class="img-border"></div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- TEAM -->
<section class="luxury-strip py-5">
    <div class="container text-center">

        <h2 class="section-title hover-line">Our Experts</h2>

        <div class="row g-4">

            <div class="col-md-3">
                <div class="team-card hover-zoom">
                    <img src="{{ asset('images/huzaifa.png') }}">
                    <h4>Perfume Master</h4>
                    <p>Fragrance Designer</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="team-card hover-zoom">
                    <img src="{{ asset('images/sirzubair.png') }}">
                    <h4>Brand Manager</h4>
                    <p>Luxury Strategy</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="team-card hover-zoom">
                    <img src="{{ asset('images/huzaifa.png') }}">
                    <h4>Quality Head</h4>
                    <p>Testing Expert</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="team-card hover-zoom">
                    <img src="{{ asset('images/huzaifa.png') }}">
                    <h4>Marketing Lead</h4>
                    <p>Global Reach</p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="cta-section text-center">
    <h2 class="hover-glow">Experience Royal Fragrance</h2>
    <p class="hover-fade">Join the world of luxury scents today</p>
    <a href="#" class="btn-anime hover-btn">Shop Now</a>
</section>

@endsection