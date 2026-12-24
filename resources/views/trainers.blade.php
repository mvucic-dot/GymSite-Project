
@extends('layouts.app')

@section('title', 'Trainers | GymSite')

@section('content')

    <!-- Trainers Hero -->
    <section class="trainers-hero">
        <div class="container text-center">

            <h1 class="display-3 fw-bold">
                MEET OUR TRAINERS
            </h1>

            <p class="lead mt-3">
                Professional guidance. Real results.
                Stronger together.
            </p>

        </div>
    </section>

    <!-- Trainers Section -->
    <section class="trainers-section py-5">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">OUR EXPERT TEAM</h2>
                <p class="text-muted">
                    Meet the people who will help you reach your goals.
                </p>
            </div>

            <div class="row g-4">

                <!-- Trainer 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card trainer-card h-100 shadow">

                        <img
                            src="https://images.unsplash.com/photo-1567013127542-490d757e51fc"
                            class="card-img-top"
                            alt="James Wilson"
                        >

                        <div class="card-body text-center">

                            <h4 class="fw-bold">James Wilson</h4>

                            <p class="text-warning fw-semibold">
                                Strength Coach
                            </p>

                            <p class="text-muted">
                                James specializes in strength training,
                                muscle development and performance.
                            </p>

                        </div>

                    </div>
                </div>

                <!-- Trainer 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card trainer-card h-100 shadow">

                        <img
                            src="https://images.unsplash.com/photo-1594381898411-846e7d193883"
                            class="card-img-top"
                            alt="Sarah Johnson"
                        >

                        <div class="card-body text-center">

                            <h4 class="fw-bold">Sarah Johnson</h4>

                            <p class="text-warning fw-semibold">
                                Fitness & Cardio Coach
                            </p>

                            <p class="text-muted">
                                Sarah helps members improve endurance,
                                fitness and overall well-being.
                            </p>

                        </div>

                    </div>
                </div>

                <!-- Trainer 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card trainer-card h-100 shadow">

                        <img
                            src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61"
                            class="card-img-top"
                            alt="Michael Brown"
                        >

                        <div class="card-body text-center">

                            <h4 class="fw-bold">Michael Brown</h4>

                            <p class="text-warning fw-semibold">
                                Personal Trainer
                            </p>

                            <p class="text-muted">
                                Michael creates personalized training
                                plans and supports individual progress.
                            </p>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- Trainers CTA -->
    <section class="trainers-cta py-5">

        <div class="container text-center">

            <h2 class="fw-bold">
                READY TO TRAIN WITH OUR TEAM?
            </h2>

            <p class="lead mt-3">
                Let our experts help you become stronger.
            </p>

            <a href="{{ route('contact') }}"
               class="btn btn-dark btn-lg mt-3">
                Start Your Journey
            </a>

        </div>

    </section>

@endsection
