@extends('Layouts.app')

   
        <!-- <-- ==================================================
   resources/views/contact.blade.php
   RAJA PERFUMES CONTACT PAGE
================================================== -- -->



@section('content')

<section class="contact-page">

    <!-- HERO SECTION -->
    <section class="contact-hero">
        <div class="overlay">
            <p class="mini-title">RAJA PERFUMES</p>
            <h1>Contact Us</h1>
            <p>
                We are always ready to assist you with premium fragrance
                collections, orders, gifting and support.
            </p>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="container py-5">

        <div class="contact-grid">

            <!-- LEFT -->
            <div class="contact-info">

                <h2>Get In Touch</h2>

                <p>
                    Experience luxury service with timeless fragrances
                    crafted for elegance and identity.
                </p>

                <div class="info-card">
                    <span>📍</span>
                    <div>
                        <h4>Address</h4>
                        <p>Karachi, Pakistan</p>
                    </div>
                </div>

                <div class="info-card">
                    <span>📞</span>
                    <div>
                        <h4>Phone</h4>
                        <p>+92 300 1234567</p>
                    </div>
                </div>

                <div class="info-card">
                    <span>✉️</span>
                    <div>
                        <h4>Email</h4>
                        <p>info@rajaperfumes.com</p>
                    </div>
                </div>

                <div class="info-card">
                    <span>⏰</span>
                    <div>
                        <h4>Hours</h4>
                        <p>Mon - Sat | 10AM - 9PM</p>
                    </div>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="contact-form-box">

                <h2>Send Message</h2>

                <form action="#" method="POST">
                    @csrf

                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" placeholder="Enter your name">
                    </div>

                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" placeholder="Enter your email">
                    </div>

                    <div class="input-group">
                        <label>Phone Number</label>
                        <input type="text" placeholder="Enter phone">
                    </div>

                    <div class="input-group">
                        <label>Subject</label>
                        <input type="text" placeholder="Enter subject">
                    </div>

                    <div class="input-group">
                        <label>Message</label>
                        <textarea rows="5" placeholder="Write your message"></textarea>
                    </div>

                    <button type="submit" class="contact-btn">
                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="contact-cta">
        <h2>Your Signature Scent Awaits</h2>
        <p>Luxury made for those who appreciate class.</p>
    </section>

</section>


    @endsection
