@extends('Layouts.app')

@section('content')

<section class="login-page">

    <div class="login-box">

        <div class="login-left">
            <h1>Welcome Back</h1>
            <p>
                Enter the world of luxury fragrances.  
                Sign in to explore premium collections.
            </p>

            <img src="{{ asset('images/7.png') }}" alt="Perfume">
        </div>

        <div class="login-right">

            <h2>Login</h2>

            <form action="#" method="POST">
                @csrf

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" placeholder="Enter your email">
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" placeholder="Enter your password">
                </div>

                <div class="login-options">
                    <label>
                        <input type="checkbox"> Remember Me
                    </label>

                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-anime">
                    Sign In
                </button>

                <p class="register-text">
                    Don't have an account?
                    <a href="{{route('register')}}">Register</a>
                </p>

            </form>

        </div>

    </div>

</section>

@endsection