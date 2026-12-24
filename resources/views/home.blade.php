
@extends('layouts.app')

@section('title', 'Home | GymSite')

@section('content')

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1 class="display-3 fw-bold">
                    BUILD YOUR
                    <span class="text-warning">STRONGER</span>
                    SELF
                </h1>

                <p class="lead mt-4">
                    Transform your body, improve your health
                    and achieve your fitness goals with GymSite.
                </p>

                <a href="{{ route('programs') }}"
                    class="btn btn-warning btn-lg mt-3">
                    Explore Programs
                </a>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <img
                    src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48"
                    alt="Modern fitness gym"
                    class="img-fluid rounded shadow"
                >
            </div>

        </div>
    </div>
</section>


<section class="programs-section py-5">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">OUR PROGRAMS</h2>
            <p class="text-muted">
                Choose your path to a stronger and healthier lifestyle.
            </p>
        </div>

        <div class="row g-4">

            <!-- Strength Training -->
            <div class="col-md-4">
                <div class="card h-100 shadow">

                    <img
                        src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61"
                        class="card-img-top"
                        alt="Strength Training"
                    >

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Strength Training
                        </h5>

                        <p class="card-text">
                            Build muscle, increase strength and
                            improve your physical performance.
                        </p>

                        <a href="{{ route('programs') }}"
                           class="btn btn-warning">
                            Learn More
                        </a>
                    </div>

                </div>
            </div>

            <!-- Cardio Training -->
            <div class="col-md-4">
                <div class="card h-100 shadow">

                    <img
                        src="https://images.unsplash.com/photo-1538805060514-97d9cc17730c"
                        class="card-img-top"
                        alt="Cardio Training"
                    >

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Cardio Training
                        </h5>

                        <p class="card-text">
                            Improve endurance, boost energy and
                            support your overall health.
                        </p>

                        <a href="{{ route('programs') }}"
                           class="btn btn-warning">
                            Learn More
                        </a>
                    </div>

                </div>
            </div>

            <!-- Personal Training -->
            <div class="col-md-4">
                <div class="card h-100 shadow">

                    <img
                        src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b"
                        class="card-img-top"
                        alt="Personal Training"
                    >

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Personal Training
                        </h5>

                        <p class="card-text">
                            Get personalized guidance and reach
                            your fitness goals with expert support.
                        </p>

                        <a href="{{ route('programs') }}"
                           class="btn btn-warning">
                            Learn More
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</section>


<section class="why-choose-section py-5">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">WHY CHOOSE GYMSITE?</h2>
            <p class="text-muted">
                Everything you need to achieve your fitness goals.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4 text-center">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-trophy"></i>
                    </div>

                    <h4>Professional Trainers</h4>

                    <p>
                        Work with experienced trainers who will
                        guide and motivate you every step of the way.
                    </p>
                </div>
            </div>

            <div class="col-md-4 text-center">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-activity"></i>
                    </div>

                    <h4>Modern Equipment</h4>

                    <p>
                        Train with modern equipment designed
                        to help you achieve better results.
                    </p>
                </div>
            </div>

            <div class="col-md-4 text-center">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h4>Friendly Community</h4>

                    <p>
                        Become part of a supportive community
                        that motivates you to keep moving forward.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>


<section class="statistics-section py-5">

    <div class="container">

        <div class="row text-center g-4">

            <div class="col-6 col-lg-3">
                <h2 class="stat-number">500+</h2>
                <p class="stat-label">Happy Members</p>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="stat-number">15+</h2>
                <p class="stat-label">Expert Trainers</p>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="stat-number">20+</h2>
                <p class="stat-label">Fitness Programs</p>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="stat-number">10+</h2>
                <p class="stat-label">Years Experience</p>
            </div>

        </div>

    </div>

</section>


<section class="cta-section py-5">

    <div class="container text-center">

        <h2 class="display-5 fw-bold">
            READY TO START YOUR FITNESS JOURNEY?
        </h2>

        <p class="lead mt-3">
            Take the first step towards a stronger and healthier you.
        </p>

        <a href="{{ route('contact') }}"
           class="btn btn-warning btn-lg mt-3">
            Join Us Today
        </a>

    </div>

</section>


@endsection
