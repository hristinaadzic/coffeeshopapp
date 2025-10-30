@extends('layouts.layout')
@section('content')

    <!-- start banner Area -->
    <section class="banner-area" id="home">
        <div class="container">
            <div class="row fullscreen d-flex align-items-center justify-content-start">
                <div class="banner-content col-lg-7">
                    <h6 class="text-white text-uppercase">Now you can feel the Energy</h6>
                    <h1>
                        Start your day with <br>
                        a black Coffee
                    </h1>
                    <a href="#" class="primary-btn text-uppercase">Buy Now</a>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->
    <!-- Hero Section -->
    <section class="hero d-flex align-items-center text-center" style="background: url('/images/coffee-bg.jpg') no-repeat center center; background-size: cover; height: 90vh;">
        <div class="container text-white">
            <h5 class="mb-3">NOW YOU CAN FEEL THE ENERGY</h5>
            <h1 class="display-4 fw-bold">Start your day with<br>a black Coffee</h1>
            <a href="{{ route('products.index') }}" class="btn btn-light mt-4">BUY NOW</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2>About Our Cafe</h2>
            <p class="mt-3">
                We started our coffee journey with a simple mission: bring people together through the love of coffee.
                Every cup is brewed with passion, care, and the finest beans.
            </p>
        </div>
    </section>

    <!-- Menu Preview -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Specialties</h2>
            <div class="row">
                @foreach($products->take(3) as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset($product->image ?? 'images/coffee-placeholder.jpg') }}" class="card-img-top" alt="{{ $product->name }}">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ Str::limit($product->description, 60) }}</p>
                                @if($product->price)
                                    <p class="fw-bold">${{ $product->price }}</p>
                                @else
                                    <p class="fw-bold">See available sizes</p>
                                @endif
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-primary">See Full Menu</a>
            </div>
        </div>
    </section>

    <!-- Reservation Call -->
    <section class="py-5 text-white text-center" style="background-color: #4e342e;">
        <div class="container">
            <h2>Reserve Your Table</h2>
            <p class="mt-2">Book your spot and enjoy a perfect coffee experience with friends.</p>
            <a href="{{ route('reservations.create') }}" class="btn btn-light mt-3">Make a Reservation</a>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2>Contact Us</h2>
            <p>Email: info@coffeeshop.com | Phone: +123 456 789</p>
            <div class="mt-3">
                <iframe
                    src="https://maps.google.com/maps?q=belgrade&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    width="100%"
                    height="300"
                    frameborder="0"
                    style="border:0;"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </section>
@endsection
