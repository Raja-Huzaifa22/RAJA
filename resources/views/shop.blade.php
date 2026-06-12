<!-- {{-- ==================================================
   resources/views/shop.blade.php
   RAJA PERFUMES — SHOP PAGE
================================================== --}} -->

@extends('Layouts.app')

@section('content')

<section class="shop-page">

    <!-- HERO -->
    <section class="shop-hero">
        <div class="overlay">
            <p class="mini-title">RAJA PERFUMES</p>
            <h1>Luxury Collection</h1>
            <p>
                Discover premium fragrances crafted with elegance,
                mystery and timeless sophistication.
            </p>
        </div>
    </section>

    <!-- FILTER -->
    <section class="container py-5">

        <div class="shop-top-bar">
            <h2>Our Signature Perfumes</h2>

            <select class="shop-select">
                <option>Sort By</option>
                <option>Price Low to High</option>
                <option>Price High to Low</option>
                <option>Newest</option>
            </select>
        </div>

        <!-- PRODUCTS -->
        <div class="product-grid">

            <!-- ITEM -->
            <div class="product-card">
                <img src="{{ asset('images/royaloud.png') }}"  class="w-100" alt="Royal Oud perfume bottle">
                <div class="product-content">
                    <h3>Royal Oud</h3>
                    <p>Deep woody notes with rich luxury essence.</p>
                    <span>Rs. 4,999</span>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">Add To Cart</a>
                </div>
            </div>

            <!-- ITEM -->
            <div class="product-card">
                <img src="{{ asset('images/2.png') }}" alt="">
                <div class="product-content">
                    <h3>Golden Mist</h3>
                    <p>Fresh citrus blended with golden amber.</p>
                    <span>Rs. 3,999</span>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">Add To Cart</a>
                </div>
            </div>

            <!-- ITEM -->
            <div class="product-card">
                <img src="{{ asset('images/3.png') }}" alt="">
                <div class="product-content">
                    <h3>Midnight Noir</h3>
                    <p>Dark sensual scent for elegant evenings.</p>
                    <span>Rs. 5,499</span>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">Add To Cart</a>
                </div>
            </div>

            <!-- ITEM -->
            <div class="product-card">
                <img src="{{ asset('images/4.png') }}" alt="">
                <div class="product-content">
                    <h3>Velvet Rose</h3>
                    <p>Romantic floral perfume with soft musk.</p>
                    <span>Rs. 4,299</span>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">Add To Cart</a>
                </div>
            </div>

            <!-- ITEM -->
            <div class="product-card">
                <img src="{{ asset('images/5.png') }}" alt="">
                <div class="product-content">
                    <h3>Arabian Gold</h3>
                    <p>Warm oriental notes inspired by royalty.</p>
                    <span>Rs. 6,199</span>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">Add To Cart</a>
                </div>
            </div>

            <!-- ITEM -->
            <div class="product-card">
                <img src="{{ asset('images/6.png') }}" alt="">
                <div class="product-content">
                    <h3>Pure Desire</h3>
                    <p>Fresh modern fragrance with bold style.</p>
                    <span>Rs. 3,799</span>
                    <a href="#" class="btn btn-sm btn-outline-light mt-2">Add To Cart</a>
                </div>
            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="shop-cta">
        <h2>Luxury You Can Wear</h2>
        <p>Choose your signature scent today.</p>
    </section>

</section>

@endsection