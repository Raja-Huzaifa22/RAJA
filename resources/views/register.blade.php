<!-- {{-- ==================================================
   resources/views/register.blade.php
   RAJA PERFUMES — REGISTER PAGE
================================================== --}} -->

@extends('Layouts.app')

@section('content')

<section class="register-page">

    <!-- LEFT SIDE -->
    <div class="register-left">
        <div class="overlay-content">
            <p class="mini-title">RAJA PERFUMES</p>
            <h1>Create Account</h1>
            <p>
                Join our luxury fragrance world and enjoy exclusive
                collections, offers and premium shopping experience.
            </p>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="register-right">

        <div class="register-box">

            <h2>Register Now</h2>

            <form action="{{route('registerdata')}}" method="POST">
                @csrf

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" placeholder="Enter your full name">
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email">
                </div>

                <div class="input-group">
                    <label>Phone Number</label>
                    <input type="text" name="number" placeholder="Enter phone number">
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password">
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="cpassword" placeholder="Confirm password">
                </div>

                <button type="submit" class="register-btn">
                    Create Account
                </button>

                <p class="login-link">
                    Already have account?
                    <a href="{{ url('/login') }}">Login Here</a>
                </p>

            </form>

        </div>

    </div>

</section>

@endsection