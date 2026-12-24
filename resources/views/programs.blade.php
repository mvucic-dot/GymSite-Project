
@extends('layouts.app')

@section('title', 'Programs | GymSite')

@section('content')

    <section class="programs-hero">
        <div class="container text-center">

            <h1 class="display-3 fw-bold">
                OUR FITNESS PROGRAMS
            </h1>

            <p class="lead mt-3">
                Find the right workout, challenge yourself
                and achieve your fitness goals.
            </p>

        </div>
    </section>

    <section class="programs-list py-5">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">CHOOSE YOUR PROGRAM</h2>
                <p class="text-muted">
                    We have something for every fitness level.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow">

                        <img
                            src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61"
                            class="card-img-top"
                            alt="Strength Training"
                        >

                        <div class="card-body">
                            <h4 class="fw-bold">Strength Training</h4>

                            <p>
                                Build muscle, increase strength
                                and improve your physical performance.
                            </p>

                            <ul>
                                <li>Weight training</li>
                                <li>Muscle building</li>
                                <li>Strength development</li>
                            </ul>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow">

                        <img
                            src="https://images.unsplash.com/photo-1538805060514-97d9cc17730c"
                            class="card-img-top"
                            alt="Cardio Training"
                        >

                        <div class="card-body">
                            <h4 class="fw-bold">Cardio Training</h4>

                            <p>
                                Improve your endurance and support
                                a healthier, more active lifestyle.
                            </p>

                            <ul>
                                <li>Running and cycling</li>
                                <li>Fat burning workouts</li>
                                <li>Endurance training</li>
                            </ul>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow">

                        <img
                            src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b"
                            class="card-img-top"
                            alt="Personal Training"
                        >

                        <div class="card-body">
                            <h4 class="fw-bold">Personal Training</h4>

                            <p>
                                Get individual attention and a
                                personalized plan from our trainers.
                            </p>

                            <ul>
                                <li>Personal workout plans</li>
                                <li>One-on-one coaching</li>
                                <li>Progress tracking</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="programs-cta py-5">
        <div class="container text-center">

            <h2 class="fw-bold">
                READY TO START TRAINING?
            </h2>

            <p class="lead mt-3">
                Choose your program and take the first step today.
            </p>

            <a href="{{ route('contact') }}"
               class="btn btn-warning btn-lg mt-3">
                Get Started
            </a>

        </div>
    </section>

@endsection
