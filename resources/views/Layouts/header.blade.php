<!-- HEADER -->
<header class="anime-header">
    <nav class="navbar navbar-expand-lg container">
        <a class="navbar-brand anime-logo" href="#">
            Raja<span>Fragrances</span>
        </a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            ☰
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="menu">
            <ul class="navbar-nav align-items-center">

     <nav class="navbar">

    <a href="/" class="anime-link {{ request()->is('/') ? 'active' : '' }}">
        HOME
    </a>

    <a href="/about" class="anime-link {{ request()->is('about') ? 'active' : '' }}">
        ABOUT
    </a>

    <a href="/services" class="anime-link {{ request()->is('services') ? 'active' : '' }}">
        SERVICES
    </a>

    <a href="/contact" class="anime-link {{ request()->is('contact') ? 'active' : '' }}">
        CONTACT
    </a>

</nav>

                <li class="nav-item ms-3">
                    <a class="btn btn-anime" href="{{route('login')}}">Login</a>
                </li>

            </ul>
        </div>
    </nav>
</header>