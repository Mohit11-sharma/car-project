@extends('layouts.master')
@section('content')
    <style>
        .feature-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            border-radius: 8px;
        }

        .who-we-are {
            padding-bottom: 10px;
        }

        .cars-section {
            /* padding: 50px; */
            border: 2px solid #777779;
            border-radius: 10px;
        }

        .cars-heading {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .car-tabs {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .car-tabs a {
            text-decoration: none;
            color: #555;
            font-weight: 500;
            padding-bottom: 5px;
        }

        .car-tabs a.active {
            color: #D9AA00;
            border-bottom: 2px solid #D9AA00;
        }

        .car-card {
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 10px;
            background: #fff;
            height: 100%;
        }

        .car-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .car-name {
            font-size: 18px;
            font-weight: 600;
            margin-top: 15px;
        }

        .car-price {
            font-size: 15px;
            color: #000;
            margin: 5px 0 15px;
        }

        .offer-btn {
            display: block;
            text-align: center;
            padding: 7px;
            border: 1px solid #D9AA00;
            color: #D9AA00;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
        }

        .custom-width {
            width: 90%;
            margin: 0 auto;
        }

        /* Fixed height for carousel */
        .banner-carousel {
            height: 500px;
            overflow: hidden;
        }

        /* Force all items to same height */
        .banner-carousel .carousel-item {
            height: 500px;
        }

        /* Image ko stretch nahi hone dena */
        .banner-carousel img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            object-position: center;
        }


        /* Active dot thoda bold */
        .banner-carousel .carousel-indicators .active {
            background-color: #000;
            opacity: 1;
        }

        .banner-carousel .carousel-indicators [data-bs-target] {
            background-color: #000;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .banner-carousel .carousel-control-prev-icon,
        .banner-carousel .carousel-control-next-icon {
            background-color: black;
            /* color: #D9AA00 */
        }
    </style>
    <div class="pb-5 custom-width" style="margin-top: 50px;">
        <div id="bannerCarousel" class="carousel slide carousel-fade banner-carousel" data-bs-ride="carousel">

            <!-- Indicators (dots) -->
            <div class="carousel-indicators">
                @foreach ($banner as $key => $item)
                    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="{{ $key }}"
                        class="{{ $key == 0 ? 'active' : '' }}">
                    </button>
                @endforeach
            </div>

            <!-- Images -->
            <div class="carousel-inner">
                @foreach ($banner as $key => $item)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <img src="{{ $item->image ? asset($item->image) : asset('assets/img/header-bg.jpg') }}"
                            class="d-block w-100" alt="banner">
                    </div>
                @endforeach
            </div>

            <!-- Arrows -->
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>

    </div>

    <div class="container cars-section mb-5 p-3">
        <div class="cars-heading">The Most searched Cars</div>
        <div class="car-tabs">
            <a href="#" class="active">SUV</a>
            <a href="#">Hatchback</a>
            <a href="#">Sedan</a>
            <a href="#">MUV</a>
            <a href="#">Luxury</a>
        </div>
        <div class="row g-4">
            @foreach ($mostViewedBlogs as $view)
                <div class="col-lg-3 col-md-6">
                    <div class="car-card position-relative">
                        <div class="feature-image">
                            <img src="{{ asset($view->image) }}" alt="{{ $view->title }}">
                        </div>
                        <div class="car-name">
                            {{ Str::limit($view->title, 30) }}
                        </div>
                        <a href="{{ route('blogs.show', $view->id) }}" class="offer-btn">
                            View January Offers
                        </a>
                    </div>
                </div>
            @endforeach
            <div class="view-all-wrap">
                <a href="{{ '/' }}" class="view-all-btn" style="text-decoration: none;">
                    View All
                    <span class="arrow">›</span>
                </a>
            </div>
        </div>
    </div>
    <div class="container cars-section mb-5 p-3">
        <div class="cars-heading">Latest Cars</div>
        <div class="car-tabs">
            <a href="#" class="active">SUV</a>
            <a href="#">Hatchback</a>
            <a href="#">Sedan</a>
            <a href="#">MUV</a>
            <a href="#">Luxury</a>
        </div>
        <div class="row g-4">
            @foreach ($blogs as $blog)
                <div class="col-lg-3 col-md-6">
                    <div class="car-card position-relative">
                        <div class="feature-image">
                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}">
                        </div>
                        <div class="car-name">
                            {{ Str::limit($blog->title, 30) }}
                        </div>
                        <a href="{{ route('blogs.show', $blog->id) }}" class="offer-btn">
                            View January Offers
                        </a>
                    </div>
                </div>
            @endforeach
            <div class="view-all-wrap">
                <a href="{{ '/' }}" class="view-all-btn" style="text-decoration: none;">
                    View All
                    <span class="arrow">›</span>
                </a>
            </div>
        </div>
    </div>
@endsection
