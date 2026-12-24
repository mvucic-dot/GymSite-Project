
@extends('layouts.app')

@section('title', 'Pricing | GymSite')

@section('content')

    <!-- Pricing Hero -->
    <section class="pricing-hero">
        <div class="container text-center">

            <h1 class="display-3 fw-bold">
                MEMBERSHIP PLANS
            </h1>

            <p class="lead mt-3">
                Choose the perfect plan for your fitness journey.
            </p>

        </div>
    </section>

    <!-- Pricing Plans -->
    <section class="pricing-section py-5">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">OUR MEMBERSHIPS</h2>
                <p class="text-muted">
                    Flexible plans designed for your goals.
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- Basic Plan -->
                <div class="col-lg-4 col-md-6">
                    <div class="card pricing-card h-100 shadow">

                        <div class="card-body text-center">

                            <h3 class="fw-bold">Basic</h3>

                            <h2 class="pricing-price">
                                €25
                                <small>/ month</small>
                            </h2>

                            <hr>

                            <ul class="pricing-features">
                                <li>Gym access</li>
                                <li>Basic equipment</li>
                                <li>Locker room access</li>
                                <li>Free fitness assessment</li>
                            </ul>

                            <a href="{{ route('contact') }}"
                               class="btn btn-outline-warning w-100">
                                Choose Basic
                            </a>

                        </div>

                    </div>
                </div>

                <!-- Standard Plan -->
                <div class="col-lg-4 col-md-6">
                    <div class="card pricing-card featured-plan h-100 shadow">

                        <div class="card-body text-center">

                            <span class="badge bg-warning text-dark mb-3">
                                MOST POPULAR
                            </span>

                            <h3 class="fw-bold">Standard</h3>

                            <h2 class="pricing-price">
                                €40
                                <small>/ month</small>
                            </h2>

                            <hr>

                            <ul class="pricing-features">
                                <li>Everything in Basic</li>
                                <li>Group fitness classes</li>
                                <li>Personal workout plan</li>
                                <li>Nutrition guidance</li>
                            </ul>

                            <a href="{{ route('contact') }}"
                               class="btn btn-warning w-100">
                                Choose Standard
                            </a>

                        </div>

                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="col-lg-4 col-md-6">
                    <div class="card pricing-card h-100 shadow">

                        <div class="card-body text-center">

                            <h3 class="fw-bold">Premium</h3>

                            <h2 class="pricing-price">
                                €60
                                <small>/ month</small>
                            </h2>

                            <hr>

                            <ul class="pricing-features">
                                <li>Everything in Standard</li>
                                <li>Personal training sessions</li>
                                <li>Priority booking</li>
                                <li>Advanced progress tracking</li>
                            </ul>

                            <a href="{{ route('contact') }}"
                               class="btn btn-outline-warning w-100">
                                Choose Premium
                            </a>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- Pricing CTA -->
    <section class="pricing-cta py-5">

        <div class="container text-center">

            <h2 class="fw-bold">
                NOT SURE WHICH PLAN TO CHOOSE?
            </h2>

            <p class="lead mt-3">
                Contact our team and we will help you find the right plan.
            </p>

            <a href="{{ route('contact') }}"
               class="btn btn-dark btn-lg mt-3">
                Contact Us
            </a>

        </div>

    </section>

@endsection
