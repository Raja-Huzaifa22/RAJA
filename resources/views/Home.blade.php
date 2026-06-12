@extends('Layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- HERO SECTION -->
<section class="hero">
    
    <div class="hero-content">
        <h1>Raja</h1>
        <p>Luxury Middle Eastern fragrances crafted with elegance and tradition.</p>
        <a  class="btn btn-anime" href="{{route('shop')}}">Explore Collection</a>
    </div> 
</section>

<!-- FEATURED COLLECTION -->
<section id="collection" class="container py-5">
    <h2 class="section-title">Signature Collection</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card card-box">
                <img src="{{ asset('images/royaloud.png') }}"  class="w-100" alt="Royal Oud perfume bottle">
                <div class="card-body text-center">
                    <h4>Royal Oud</h4>
                    <p>Deep woody oud with timeless royal elegance.</p>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">View Product</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-box">
                <img src="{{ asset('images/goldenmusk.png') }}" class="w-100" alt="Golden Musk perfume bottle">
                <div class="card-body text-center">
                    <h4>Golden Musk</h4>
                    <p>Warm musk blended with luxurious golden notes.</p>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">View Product</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-box">
                <img src="{{ asset('images/amberdesire.png') }}" class="w-100" alt="Amber Desire perfume bottle">
                <div class="card-body text-center">
                    <h4>Amber Desire</h4>
                    <p>Rich amber fragrance with a sensual finish.</p>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">View Product</a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ABOUT -->
<section class="container py-5">
    <h2 class="section-title">About Raja</h2>

    <div class="row align-items-center">
        <div class="col-md-6 aboutsection">
            <img src="{{ asset('images/aboutraja.png') }}" alt="" class="img-fluid rounded-4 shadow" alt="Raja Perfumes workshop">
        </div>

        <div class="col-md-6">
            <p class="fs-5 text-light">
                Raja Perfumes blends Middle Eastern heritage with modern luxury.
                Every fragrance is designed to leave a memorable impression.
            </p>

            <p class="text-light">
                Crafted with premium oud, musk, amber and floral essences.
            </p>
        </div>
    </div>
</section>

<!-- WHY CHOOSE -->
<section class="container py-5">
    <h2 class="section-title">Why Choose Raja</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card card-box p-4 text-center">
                <h3>Premium Oils</h3>
                <p>Long lasting imported fragrance oils.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-box p-4 text-center">
                <h3>Royal Luxury</h3>
                <p>Elegant bottles inspired by Arabian heritage.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-box p-4 text-center">
                <h3>Lasting Impact</h3>
                <p>Powerful scents that stay all day long.</p>
            </div>
        </div>

    </div>
</section>

<!-- GALLERY -->
<section class="container py-5">

    <h2 class="text-center mb-4">Luxury Gallery</h2>

    <div id="perfumeSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#perfumeSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#perfumeSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#perfumeSlider" data-bs-slide-to="2"></button>
        </div>

<!-- Carousel Wrapper - needs id and data attributes -->
<div id="perfumeCarousel" class="carousel slide" data-bs-ride="carousel">

    <!-- Slides -->
    <div class="carousel-inner rounded-4 shadow">

        <div class="carousel-item active">
            <img src="{{ asset('images/customfragrance.jpg') }}"
                 class="d-block w-100 carousel-img"
                 alt="Luxury perfume display">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/444.png') }}"
                 class="d-block w-100 carousel-img"
                 alt="Raja Perfumes collection">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/666.png') }}"
                 class="d-block w-100 carousel-img"
                 alt="Middle Eastern fragrance bottles">
        </div>

    </div>

    <!-- Controls (optional but recommended) -->
    <button class="carousel-control-prev" type="button" data-bs-target="#perfumeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#perfumeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

        <!-- Prev -->
        <button class="carousel-control-prev" type="button" data-bs-target="#perfumeSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <!-- Next -->
        <button class="carousel-control-next" type="button" data-bs-target="#perfumeSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

</section>

@endsection