<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                GymSite
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('programs') }}">Programs</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pricing') }}">Pricing</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('trainers') }}">Trainers</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
</header>


    <main>
        @yield('content')
    </main>


<footer class="footer-section">

    <div class="container py-5">

        <div class="row g-4">

            <div class="col-lg-4">
                <h3 class="fw-bold text-warning">GymSite</h3>

                <p class="footer-text mt-3">
                    Your fitness journey starts here.
                    Train harder, feel stronger and become
                    the best version of yourself.
                </p>
            </div>

            <div class="col-lg-2 col-md-4">
                <h5>Quick Links</h5>

                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('programs') }}">Programs</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5>Company</h5>

                <ul class="footer-links">
                    <li><a href="{{ route('trainers') }}">Our Trainers</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5>Contact</h5>

                <p class="footer-text">
                    Email: info@gymsite.com
                </p>

                <p class="footer-text">
                    Phone: +381 60 123 4567
                </p>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="text-center">
            <p class="footer-text mb-0">
                &copy; 2026 GymSite. All rights reserved.
            </p>
        </div>

    </div>

</footer>

</body>
</html>