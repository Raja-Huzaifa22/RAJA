@extends('Layouts.app')


@section('content')

<!-- HERO -->
<section class="services-hero">
    <div class="hero-overlay">
        <div class="container text-center">
            <h1 class="fade-up">Our Services</h1>
            <p class="fade-up delay-1">
                Premium fragrance experiences crafted with luxury, elegance and perfection.
            </p>
            <a href="#services-main" class="btn-anime fade-up delay-2">Explore Services</a>
        </div>
    </div>
</section>

<!-- MAIN SERVICES -->
<section class="py-5" id="services-main">
    <div class="container">
        <h2 class="section-title reveal">What We Offer</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-box service-card reveal">
                    <div class="service-icon">🌟</div>
                    <h3>Luxury Perfumes</h3>
                    <p>
                        Discover rich oriental, woody, floral and fresh perfumes made with premium oils.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box service-card reveal">
                    <div class="service-icon">🎁</div>
                    <h3>Gift Packaging</h3>
                    <p>
                        Elegant royal gift boxes designed for birthdays, weddings and special moments.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box service-card reveal">
                    <div class="service-icon">👑</div>
                    <h3>Exclusive Collections</h3>
                    <p>
                        Limited edition fragrances created for people who demand uniqueness.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CUSTOM SERVICE -->
<section class="py-5 luxury-strip">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-md-6">
                <img src="{{ asset('images/customfragrance.jpg') }}"  class="img-fluid service-img reveal" alt="">
            </div>

            <div class="col-md-6">
                <h2 class="section-title text-start reveal">Custom Fragrance Creation</h2>
                <p class="service-text reveal">
                    We help create personalized scents based on your personality, style and mood.
                    A fragrance that becomes your signature identity.
                </p>

                <ul class="service-list reveal">
                    <li>✔ Personal consultation</li>
                    <li>✔ Premium notes selection</li>
                    <li>✔ Exclusive packaging</li>
                    <li>✔ Long lasting formula</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title reveal">Luxury Experience</h2>

        <div class="row g-4">

            <div class="col-md-3">
                <div class="mini-box reveal">
                    <h3>100+</h3>
                    <p>Fragrances</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mini-box reveal">
                    <h3>10K+</h3>
                    <p>Happy Clients</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mini-box reveal">
                    <h3>24/7</h3>
                    <p>Support</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mini-box reveal">
                    <h3>Premium</h3>
                    <p>Quality</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- DELIVERY -->
<section class="py-5 luxury-strip">
    <div class="container">
        <h2 class="section-title reveal">Delivery & Care</h2>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="card-box service-card reveal">
                    <h3>🚚 Fast Delivery</h3>
                    <p>
                        Quick and secure delivery across Pakistan with safe packaging.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-box service-card reveal">
                    <h3>💎 Premium Support</h3>
                    <p>
                        Dedicated assistance for fragrance selection and customer satisfaction.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title reveal">Client Reviews</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-box review-box reveal">
                    <p>"Best perfume quality I have used. Truly luxury."</p>
                    <h4>- Ahmed</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box review-box reveal">
                    <p>"Packaging and scent both were outstanding."</p>
                    <h4>- Hamza</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box review-box reveal">
                    <p>"Long lasting fragrance. Highly recommended."</p>
                    <h4>- Bilal</h4>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="services-cta">
    <div class="container text-center">
        <h2 class="fade-up">Ready For Luxury?</h2>
        <p class="fade-up delay-1">Choose your signature scent today.</p>
        <a href="#" class="btn-anime fade-up delay-2">Shop Now</a>
    </div>
</section>

@endsection
   
