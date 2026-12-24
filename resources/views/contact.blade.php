
@extends('layouts.app')

@section('title', 'Contact')

@section('content')

    {{-- Contact Hero --}}
    <section class="bg-light py-5">
        <div class="container text-center py-4">
            <h1 class="display-4 fw-bold">Get In Touch</h1>
            <p class="lead text-muted">
                Have questions? We are here to help you start your fitness journey.
            </p>
        </div>
    </section>

    {{-- Contact Section --}}
    <section class="container py-5">

        <div class="row g-5">

            {{-- Contact Information --}}
            <div class="col-lg-5">

                <h2 class="fw-bold mb-4">Contact Information</h2>

                <p class="text-muted mb-4">
                    We'd love to hear from you.
                    Reach out to us using the contact details below.
                </p>

                <div class="mb-4">
                    <h5 class="fw-bold">Address</h5>
                    <p class="text-muted">
                        Your Gym Address, Your City
                    </p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold">Phone</h5>
                    <p class="text-muted">
                        +381 XX XXX XXXX
                    </p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold">Email</h5>
                    <p class="text-muted">
                        info@gymsite.com
                    </p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold">Opening Hours</h5>
                    <p class="text-muted mb-1">
                        Monday - Friday: 06:00 - 22:00
                    </p>
                    <p class="text-muted mb-1">
                        Saturday: 08:00 - 20:00
                    </p>
                    <p class="text-muted">
                        Sunday: 08:00 - 16:00
                    </p>
                </div>

            </div>

            {{-- Contact Form --}}
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm p-4">

                    <h2 class="fw-bold mb-4">Send Us a Message</h2>

                    <form>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="name" class="form-label">
                                    Full Name
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    placeholder="Your name"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    Email Address
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="Your email"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    Phone Number
                                </label>
                                <input
                                    type="tel"
                                    class="form-control"
                                    id="phone"
                                    name="phone"
                                    placeholder="Your phone number"
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label">
                                    Subject
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="subject"
                                    name="subject"
                                    placeholder="Message subject"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">
                                    Your Message
                                </label>
                                <textarea
                                    class="form-control"
                                    id="message"
                                    name="message"
                                    rows="5"
                                    placeholder="Write your message here..."
                                    required
                                ></textarea>
                            </div>

                            <div class="col-12">
                                <button
                                    type="button"
                                    class="btn btn-dark btn-lg mt-3"
                                >
                                    Send Message
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

    {{-- Contact CTA --}}
    <section class="bg-light py-5">
        <div class="container text-center py-4">

            <h2 class="fw-bold">Ready to Start Your Fitness Journey?</h2>

            <p class="lead text-muted">
                Join GymSite today and take the first step towards a healthier lifestyle.
            </p>

            <a href="{{ route('programs') }}"
               class="btn btn-dark btn-lg mt-3">
                Explore Our Programs
            </a>

        </div>
    </section>

@endsection
