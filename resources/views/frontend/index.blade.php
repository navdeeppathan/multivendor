@extends('frontend.layouts.master')

@section('title', __('home.title'))

@section('main-content')
    <style>
        /* ===== Global ===== */
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sectionpadding {
            padding: 60px 0;
        }

        .text-muted-small {
            font-size: 14px;
            color: #777;
        }

        /* ===== HERO / BANNER ===== */
        #Gslider .carousel-inner {
            color: black;
        }

        #Gslider .carousel-inner {
            height: 100%;
        }

        #Gslider .carousel-inner img {
            width: 100% !important;
            object-fit: cover;
            opacity: 0.9;
        }

        #Gslider .carousel-inner .carousel-caption {
            bottom: 20%;
        }

        #Gslider .carousel-inner .carousel-caption h1 {
            font-size: 46px;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.4);
        }

        #Gslider .carousel-inner .carousel-caption p {
            font-size: 18px;
            color: #f1f1f1;
            margin: 20px 0 25px 0;
            max-width: 480px;
        }

        #Gslider .carousel-caption .hero-btn {
            display: inline-block;
            padding: 10px 26px;
            border-radius: 30px;
            background: #ff5a3c;
            color: #fff;
            font-weight: 600;
            border: none;
            text-decoration: none;
        }

        #Gslider .carousel-caption .hero-btn:hover {
            background: #e0482e;
        }

        #Gslider .carousel-indicators {
            bottom: 20px;
        }

        /* ===== FEATURED RENTAL BIKES SLIDER ===== */
        .feature-sec {
            background: #f7f7f7;
        }

        .section-heading h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .section-heading p {
            font-size: 14px;
            color: #888;
            margin-bottom: 0;
        }

        .featured-slider .featured-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .featured-slider .featured-item:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .featured-img {
            position: relative;
        }

        .featured-img img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            border-radius: 12px;
            transition: transform 0.4s ease;
        }

        .featured-item:hover .featured-img img {
            transform: scale(1.06);
        }

        .featured-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent, rgba(0, 0, 0, 0.7));
            color: #fff;
            text-align: center;
            padding: 12px;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .featured-overlay .title {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        /* ===== BEST SELLER GRID ===== */
        .product-card {
            position: relative;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .product-img-wrapper {
            position: relative;
            overflow: hidden;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-img-wrapper img {
            transform: scale(1.08);
        }

        .product-hover-icons {
            position: absolute;
            left: 50%;
            bottom: 12px;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .product-card:hover .product-hover-icons {
            opacity: 1;
        }

        .product-hover-icons button {
            background: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 10px;
            cursor: pointer;
            font-size: 14px;
            color: #333;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }

        .product-hover-icons button a {
            color: inherit;
        }

        .product-details {
            padding: 10px 10px 14px;
        }

        .product-title {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 4px;
            min-height: 36px;
        }

        .product-price {
            font-size: 15px;
            color: #111;
            font-weight: 600;
        }

        /* ===== QUICK VIEW MODAL (CUSTOM OVERLAY) ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .modal-content-custom {
            background: #fff;
            max-width: 1000px;
            width: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
            border-radius: 10px;
            overflow: hidden;
        }

        .modal-close-button {
            position: absolute;
            top: 12px;
            right: 15px;
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
        }

        .modal-body-custom {
            display: flex;
            flex-wrap: wrap;
            padding: 30px 24px 24px;
            gap: 24px;
        }

        .modal-image {
            flex: 0 0 260px;
        }

        .modal-image img {
            max-width: 100%;
            border-radius: 10px;
            object-fit: cover;
        }

        .modal-details {
            flex: 1;
            min-width: 260px;
        }

        .modal-details h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .badge-row {
            margin-bottom: 10px;
        }

        .badge-custom {
            background: #111;
            color: #fff;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 4px;
            margin-right: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .alert-text {
            color: #ff4d4f;
            font-size: 12px;
            font-weight: 500;
        }

        .price {
            font-size: 20px;
            margin: 10px 0;
            font-weight: 700;
        }

        .description {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            max-height: 80px;
            overflow: hidden;
        }

        .quantity-label {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .quantity-control {
            display: inline-flex;
            align-items: center;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
        }

        .quantity-control button {
            width: 32px;
            height: 32px;
            background: #f3f3f3;
            border: none;
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
        }

        .quantity-control input {
            width: 50px;
            text-align: center;
            border: none;
            outline: none;
            font-size: 14px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .btn-modal-primary {
            background: #111;
            color: #fff;
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            flex: 1;
        }

        .btn-modal-secondary {
            background: #fff;
            border: 1px solid #ddd;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-modal-secondary i {
            font-size: 14px;
        }

        .buy-now {
            background: #ff5a3c;
            color: #fff;
            border: none;
            padding: 10px 0;
            font-weight: 700;
            font-size: 14px;
            width: 100%;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .buy-now:hover {
            background: #e0482e;
        }

        .modal-links-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-top: 4px;
        }

        .modal-links-row a {
            color: #555;
            text-decoration: underline;
            font-weight: 500;
        }

        @media (max-width: 767.98px) {
            #Gslider .carousel-inner .carousel-caption h1 {
                font-size: 26px;
            }

            #Gslider .carousel-inner .carousel-caption p {
                font-size: 14px;
            }

            .modal-body-custom {
                padding: 20px 16px;
            }

            .modal-image {
                flex: 1 0 100%;
            }
        }

        /* ===== BLOG SECTION (placeholder) ===== */
        .blog-sec {
            padding: 60px 20px;
            background: #fff;
        }

        .blog-heading {
            text-align: center;
            font-size: 32px;
            margin-bottom: 40px;
        }

        .blog-row {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .blog-card {
            flex: 0 0 30%;
            background: #fff;
            text-align: center;
            position: relative;
        }

        .blog-image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
        }

        .blog-image-wrapper img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.4s ease;
            border-radius: 10px;
        }

        .blog-label {
            position: absolute;
            top: 14px;
            left: 10px;
            background: black;
            color: #fff;
            font-size: 10px;
            padding: 6px 15px;
            font-weight: bold;
            border-radius: 4px;
        }

        .blog-title {
            font-size: 18px;
            margin: 16px 0 8px;
            padding: 0 10px;
        }

        .read-more {
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            color: black;
            text-decoration: none;
            margin-top: 6px;
            font-size: 14px;
        }

        .read-more .arrow {
            margin-left: 5px;
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .read-more:hover .arrow {
            transform: translateX(4px);
        }
    </style>

    @php
        $locale = app()->getLocale();
    @endphp

    {{-- ======================= HERO / BANNER ======================= --}}
    {{-- @if(count($banners) > 0)
        <section id="Gslider" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                @foreach($banners as $key => $banner)
                    <li data-target="#Gslider" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
                @endforeach
            </ol>
            <div class="carousel-inner" role="listbox">
                @foreach($banners as $key => $banner)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <img class="first-slide" src="{{ $banner->photo }}" alt="Slide {{ $key + 1 }}">
                        <div class="carousel-caption text-left">
                            <!--@if(!empty($banner->title))-->
                            <!--    <h1 class="wow fadeInDown">{{ $banner->title }}</h1>-->
                            <!--@endif-->
                            <!--@if(!empty($banner->description))-->
                            <!--    <p>{!! html_entity_decode($banner->description) !!}</p>-->
                            <!--@endif-->
                            <a href="{{ route('product-grids') }}" class="hero-btn">Book Your Ride</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <a class="carousel-control-prev" href="#Gslider" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">@lang('home.previous')</span>
            </a>
            <a class="carousel-control-next" href="#Gslider" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">@lang('home.next')</span>
            </a>
        </section>
    @endif --}}

    {{-- Blade View File --}}
{{-- Navigation Bar --}}
{{-- <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
    <div class="container-fluid px-4">
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('home')}}"><strong>Home</strong></a>
                </li>
                <li class="nav-item">
                   <a class="nav-link" href="{{route('about-us')}}"><strong>About Us</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('/newarrival')}}"><strong>New Arrival</strong></a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="{{ route('category.details', 'rental-bike') }}">Rental Bike</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="{{ route('category.details', 'selling-bike') }}">Selling Bike</a>
                </li>
                <li class="nav-item">
                    
                    <a class="nav-link" href="{{route('contact')}}"><strong>Contact Us</strong></a>
                </li>
            </ul>
        </div>
    </div>
</nav> --}}


@if(count($banners) > 0)
<section id="modernCarousel" class="position-relative">
    <div class="carousel-container">
        <div class="carousel-slides">
            @foreach($banners as $key => $banner)
                <div class="carousel-slide {{ $key == 0 ? 'active' : '' }}" data-slide="{{ $key }}">
                    <div class="slide-image">
                        <img src="{{ $banner->photo }}" alt="{{ $banner->title ?? 'Slide ' . ($key + 1) }}">
                        <div class="image-overlay"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Navigation Dots --}}
        <div class="carousel-indicators">
            @foreach($banners as $key => $banner)
                <button 
                    class="indicator-dot {{ $key == 0 ? 'active' : '' }}" 
                    data-slide-to="{{ $key }}"
                    aria-label="Slide {{ $key + 1 }}">
                </button>
            @endforeach
        </div>

        {{-- Project Labels --}}
        <div class="project-labels">
            @foreach($banners as $key => $banner)
                @if(!empty($banner->location))
                <div class="project-label {{ $key == 0 ? 'active' : '' }}" data-slide="{{ $key }}">
                    @if(!empty($banner->location_code))
                        <span class="location-code">{{ $banner->location_code }}</span>
                    @endif
                    <span class="location-name">{{ $banner->location }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Navbar Styles */
    .navbar {
        position: sticky;
        top: 0;
        /* z-index: 1000; */
        padding: 6px 0;
        background: #fff;
    }

    .navbar-brand {
        font-size: clamp(18px, 4vw, 24px);
    }

        .logo-img {
        width: 90px;         /* Default size for desktop */
        height: auto;
        display: block;
    }

    /* Tablets */
    @media (max-width: 992px) {
        .logo-img {
            width: 150px;
        }
    }

    /* Small Tablets / Large Phones */
    @media (max-width: 768px) {
        .logo-img {
            width: 130px;
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .logo-img {
            width: 110px;
        }
    }

    /* Small Mobile */
    @media (max-width: 400px) {
        .logo-img {
            width: 90px;
        }
    }


    .nav-link {
        font-weight: 500;
        padding: 8px 16px !important;
        transition: color 0.3s ease;
        font-size: clamp(14px, 2vw, 16px);
    }

    .nav-link:hover,
    .nav-link.active {
        color: #0d6efd !important;
    }

    /* Modern Carousel Styles */
    #modernCarousel {
        width: 100%;
        height: calc(90vh - 60px);
        min-height: 400px;
        max-height: 900px;
        overflow: hidden;
        position: relative;
    }

    .carousel-container {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .carousel-slides {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .carousel-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 1s ease-in-out, visibility 1s ease-in-out;
    }

    .carousel-slide.active {
        opacity: 1;
        visibility: visible;
        /*z-index: 1;*/
    }

    .slide-image {
        width: 100%;
        height: 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        /*background: #000;*/
    }

    .slide-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    /*.image-overlay {*/
    /*    position: absolute;*/
    /*    top: 0;*/
    /*    left: 0;*/
    /*    width: 100%;*/
    /*    height: 100%;*/
    /*    background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.4) 100%);*/
    /*    pointer-events: none;*/
    /*}*/

    /* Carousel Indicators */
    .carousel-indicators {
        position: absolute;
        bottom: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 12px;
        padding: 10px 20px;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 30px;
        backdrop-filter: blur(10px);
    }

    .indicator-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        border: 2px solid rgba(255, 255, 255, 0.7);
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0;
        flex-shrink: 0;
    }

    .indicator-dot:hover {
        background: rgba(255, 255, 255, 0.7);
        transform: scale(1.15);
    }

    .indicator-dot.active {
        background: #ffffff;
        border-color: #ffffff;
        width: 24px;
        border-radius: 10px;
    }

    /* Project Labels */
    .project-labels {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 30px;
        padding: 0 15px;
        flex-wrap: wrap;
        justify-content: center;
        max-width: 100%;
    }

    .project-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        cursor: pointer;
        opacity: 0.6;
        transition: all 0.3s ease;
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(5px);
    }

    .project-label:hover,
    .project-label.active {
        opacity: 1;
        background: rgba(0, 0, 0, 0.5);
    }

    .location-code {
        font-size: clamp(11px, 2vw, 13px);
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 3px;
        color: #ffffff;
    }

    .location-name {
        font-size: clamp(12px, 2vw, 14px);
        font-weight: 400;
        color: #ffffff;
        white-space: nowrap;
    }

    /* Tablet Landscape - 1024px and below */
    @media (max-width: 1024px) {
        #modernCarousel {
            height: calc(100vh - 60px);
            min-height: 500px;
        }

        .carousel-indicators {
            bottom: 70px;
            gap: 10px;
            padding: 8px 16px;
        }

        .indicator-dot {
            width: 9px;
            height: 9px;
        }

        .indicator-dot.active {
            width: 20px;
        }

        .project-labels {
            gap: 20px;
            bottom: 15px;
        }

          .slide-image img {
       
        object-fit: contain;
        object-position: center;
    }
    }

    /* Tablet Portrait - 768px and below */
    @media (max-width: 768px) {
        .navbar {
            padding: 10px 0;
        }

        .navbar-brand {
            font-size: 20px;
        }

        .nav-link {
            padding: 10px 15px !important;
        }

        #modernCarousel {
            height: calc(100vh - 56px);
            min-height: 450px;
        }

        .carousel-indicators {
            bottom: 65px;
            gap: 8px;
            padding: 6px 12px;
        }

        .indicator-dot {
            width: 8px;
            height: 8px;
        }

        .indicator-dot.active {
            width: 18px;
        }

        .project-labels {
            bottom: 12px;
            gap: 15px;
            padding: 0 10px;
        }

        .project-label {
            padding: 6px 10px;
        }

        .location-code {
            font-size: 11px;
        }

        .location-name {
            font-size: 12px;
        }
               .slide-image img {
       
        object-fit: contain;
        object-position: center;
    }
    }

    /* Mobile Landscape - 640px and below */
    @media (max-width: 640px) {
        #modernCarousel {
            height: calc(100vh - 56px);
            min-height: 400px;
        }

        .carousel-indicators {
            bottom: 60px;
        }

        .project-labels {
            gap: 12px;
        }
    }

    /* Mobile Portrait - 480px and below */
    @media (max-width: 480px) {
        .navbar-brand {
            font-size: 18px;
        }

        .navbar-toggler {
            padding: 4px 8px;
            font-size: 18px;
        }

        #modernCarousel {
            height: calc(100vh - 56px);
            min-height: 350px;
        }

        .carousel-indicators {
            bottom: 55px;
            gap: 6px;
            padding: 5px 10px;
        }

        .indicator-dot {
            width: 7px;
            height: 7px;
            border-width: 1.5px;
        }

        .indicator-dot.active {
            width: 16px;
        }

        .project-labels {
            bottom: 10px;
            gap: 8px;
            padding: 0 8px;
        }

        .project-label {
            padding: 5px 8px;
        }

        .location-code {
            font-size: 10px;
            letter-spacing: 0.5px;
        }

        .location-name {
            font-size: 11px;
        }
               .slide-image img {
       
        object-fit: contain;
        object-position: center;
    }
    }

    /* Extra Small Mobile - 375px and below */
    @media (max-width: 375px) {
        .navbar-brand {
            font-size: 16px;
        }

        #modernCarousel {
            min-height: 300px;
        }

        .carousel-indicators {
            bottom: 50px;
            gap: 5px;
            padding: 4px 8px;
        }

        .indicator-dot {
            width: 6px;
            height: 6px;
        }

        .indicator-dot.active {
            width: 14px;
        }

        .project-labels {
            gap: 6px;
            flex-wrap: wrap;
        }

        .project-label {
            padding: 4px 6px;
        }

        .location-code {
            font-size: 9px;
        }

        .location-name {
            font-size: 10px;
        }
               .slide-image img {
       
        object-fit: contain;
        object-position: center;
    }
    }

    /* Very Small Mobile - 320px and below */
    @media (max-width: 320px) {
        .navbar {
            padding: 8px 0;
        }

        .container-fluid {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        #modernCarousel {
            min-height: 280px;
        }

        .carousel-indicators {
            bottom: 45px;
        }

        .project-labels {
            bottom: 8px;
        }
               .slide-image img {
       
        object-fit: contain;
        object-position: center;
    }
    }

    /* Landscape Orientation on Mobile */
    @media (max-height: 500px) and (orientation: landscape) {
        #modernCarousel {
            height: auto;
            min-height: 100vh;
        }

        .carousel-indicators {
            bottom: 40px;
        }

        .project-labels {
            display: none;
        }
               .slide-image img {
       
        object-fit: contain;
        object-position: center;
    }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('modernCarousel');
        if (!carousel) return;

        const slides = carousel.querySelectorAll('.carousel-slide');
        const indicators = carousel.querySelectorAll('.indicator-dot');
        const projectLabels = carousel.querySelectorAll('.project-label');
        let currentSlide = 0;
        let autoplayInterval;
        let touchStartX = 0;
        let touchEndX = 0;

        function goToSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            indicators.forEach(ind => ind.classList.remove('active'));
            projectLabels.forEach(label => label.classList.remove('active'));

            slides[index].classList.add('active');
            indicators[index].classList.add('active');
            if (projectLabels[index]) {
                projectLabels[index].classList.add('active');
            }

            currentSlide = index;
        }

        function nextSlide() {
            const next = (currentSlide + 1) % slides.length;
            goToSlide(next);
        }

        function prevSlide() {
            const prev = currentSlide === 0 ? slides.length - 1 : currentSlide - 1;
            goToSlide(prev);
        }

        function startAutoplay() {
            autoplayInterval = setInterval(nextSlide, 5000);
        }

        function stopAutoplay() {
            clearInterval(autoplayInterval);
        }

        // Indicator click events
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                goToSlide(index);
                stopAutoplay();
                startAutoplay();
            });
        });

        // Project label click events
        projectLabels.forEach((label, index) => {
            label.addEventListener('click', () => {
                goToSlide(index);
                stopAutoplay();
                startAutoplay();
            });
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
                stopAutoplay();
                startAutoplay();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
                stopAutoplay();
                startAutoplay();
            }
        });

        // Touch/Swipe support
        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });

        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
                stopAutoplay();
                startAutoplay();
            }
        }

        // Pause on hover (desktop only)
        if (window.matchMedia('(hover: hover)').matches) {
            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', startAutoplay);
        }

        // Start autoplay
        startAutoplay();

        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                goToSlide(currentSlide);
            }, 250);
        });
    });
</script>
@endif

    {{-- ======================= RENTAL BIKE FEATURED SLIDER ======================= --}}
    

 




    <div class="gallery-container">

        <div class="img-box">
            <img src="/frontend/product/e9.jpeg" alt="">
        </div>

        <div class="img-box">
            <img src="/frontend/product/e10.png" alt="">
        </div>

    </div>

    <div class="gallery-row">

        <div class="img-box">
            <img src="/frontend/product/e1.jpeg" alt="">
        </div>

        <div class="img-box">
            <img src="/frontend/product/e2.jpeg" alt="">
        </div>

        <div class="img-box">
            <img src="/frontend/product/e3.jpeg" alt="">
        </div>

        <div class="img-box">
            <img src="/frontend/product/e7.jpeg" alt="">
        </div>

       



    </div>

    <div class="section-container">

        <!-- LEFT TEXT -->
        <div class="fade-left">
            <h2 class="section-title">Sparsh Use in the UK</h2>

            <p class="section-text">
               Jewellery has long been a symbol of beauty, tradition and personal expression across the UK. From everyday wear to special occasions like weddings, festivals and celebrations, jewellery plays an important role in enhancing style and marking meaningful moments in life.

            </p>

            <p class="section-text">
               Modern jewellery combines timeless craftsmanship with contemporary design, offering pieces that suit every taste—from elegant gold and diamond collections to minimalist silver and gemstone styles. Whether worn for cultural significance, fashion, or as a treasured gift, jewellery adds a touch of sophistication and individuality to any look.
            </p>

            <p class="section-text">
               With growing appreciation for quality, sustainability and ethical sourcing, today’s jewellery buyers value craftsmanship as much as design. Carefully crafted pieces are made to last, becoming keepsakes that can be passed down through generations.

Whether you’re looking for something subtle for everyday elegance or a statement piece for a special occasion, jewellery offers lasting beauty, emotional value and a way to express who you are—making it more than just an accessory.
            </p>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="img-box fade-right">
            <img src="/frontend/product/e8.png" alt="E-bike riding in the UK">
        </div>

    </div>



    {{-- ======================= BEST SELLERS ======================= --}}
    <section class="feature-sec sectionpadding" style="background:#ffffff;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="section-heading">
                        <h1><strong>Best Sellers</strong></h1>
                        <p>Shop the Latest Styles: Stay ahead of the curve with our newest arrivals</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-4">
                @php
                    $bestSellerProducts = DB::table('products')
                        ->where('status', 'active')
                        ->orderBy('id', 'DESC')
                        ->limit(4)
                        ->get();
                @endphp

                @foreach($bestSellerProducts as $product)
                    @php
                        $photos = json_decode($product->photo);
                        $summary = isset($product->summary) ? strip_tags($product->summary) : '';
                        $shortDesc = \Illuminate\Support\Str::limit($summary, 130);
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="product-card">
                            <div class="product-img-wrapper">
                                @if(!empty($photos) && isset($photos[0]))
                                    {{-- <a href="{{ route('product-grids', $product->slug) }}"> --}}
                                    <a href="{{ route('product-grids', ['slug' => $product->slug]) }}">

                                        <img src="{{ asset($photos[0]) }}" alt="{{ $product->title }}" class="img-fluid">
                                    </a>
                                @endif

                                <div class="product-hover-icons">
                                    <button type="button" title="Add to Cart">
                                        <a href="{{ route('add-to-cart', $product->slug) }}">
                                            <i class="fas fa-shopping-bag"></i>
                                        </a>
                                    </button>

                                    <button type="button" title="Add to Wishlist">
                                        <a href="{{ route('add-to-wishlist', $product->slug) }}">
                                            <i class="far fa-heart"></i>
                                        </a>
                                    </button>

                                    <button
                                        type="button"
                                        title="Quick View"
                                        onclick="openModal(this)"
                                        data-title="{{ $product->title }}"
                                        data-price="{{ number_format($product->price, 2) }}"
                                        data-image="{{ !empty($photos) && isset($photos[0]) ? asset($photos[0]) : '' }}"
                                        data-description="{{ $shortDesc }}"
                                        data-cart="{{ route('add-to-cart', $product->slug) }}"
                                        data-detail="{{ route('product-detail', $product->slug) }}"
                                        data-wishlist="{{ route('add-to-wishlist', $product->slug) }}"
                                    >
                                        <i class="far fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="product-details">
                                <h5 class="product-title">{{ $product->title }}</h5>
                                {{-- <p class="product-price">
                                    <strong>£ {{ number_format($product->price, 2) }}</strong>
                                </p> --}}
                               <p class="product-price">
                                    @if($product->discount && $product->discount > 0)
                                        @php
                                            $discountedPrice = $product->price - ($product->price * $product->discount / 100);
                                        @endphp
                                        <span class="original-price" style="text-decoration: line-through; color: #888;">
                                            £ {{ number_format($product->price, 2) }}
                                        </span>
                                        <strong class="discounted-price" style="color: #e53935; margin-left: 5px;">
                                            £ {{ number_format($discountedPrice, 2) }}
                                        </strong>
                                        <span class="discount-badge" style="background: #e53935; color: #fff; padding: 2px 5px; border-radius: 3px; margin-left: 5px;">
                                            -{{ $product->discount }}%
                                        </span>
                                    @else
                                        <strong>£ {{ number_format($product->price, 2) }}</strong>
                                    @endif
                                </p>


                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

           <div class="text-center mt-3">
                <a href="{{ route('product-grids') }}" class="hero-btn">View All</a>
            </div>
            <style>
                .hero-btn {
                    display: inline-block;
                    padding: 14px 32px;
                    background: transparent;
                    color: #fff;
                    font-size: 16px;
                    font-weight: 600;
                    text-decoration: none;
                    border-radius: 6px;
                    letter-spacing: 0.5px;
                    transition: all 0.3s ease;
                    border: 2px solid #111;
                }

                /* Hover effect */
                .hero-btn:hover {
                    background: transparent;
                    color: #111;
                    transform: translateY(-2px);
                    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
                }

                /* Active click */
                .hero-btn:active {
                    transform: translateY(0);
                    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
                }

                /* Focus (accessibility) */
                .hero-btn:focus {
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(0,0,0,0.25);
                }

            </style>

        </div>
    </section>

    {{-- ======================= BLOG / CONTENT (OPTIONAL) ======================= --}}
    <!--<section class="blog-sec">-->
    <!--    <div class="container">-->
    <!--        <h2 class="blog-heading">Ride Stories & Tips</h2>-->
    <!--        <p class="text-center text-muted-small mb-4">-->
    <!--            Get inspiration for your next trip, riding safety tips, bike maintenance & more.-->
    <!--        </p>-->
    <!--        <div class="blog-row">-->
    <!--            @if(!empty($posts))-->
    <!--                @foreach($posts as $post)-->
    <!--                    <div class="blog-card">-->
    <!--                        <div class="blog-image-wrapper">-->
    <!--                            <a href="{{ route('blog.detail', $post->slug) }}">-->
    <!--                                <img src="{{ $post->photo }}" alt="{{ $post->title }}" class="blog-image">-->
    <!--                            </a>-->
    <!--                            <span class="blog-label">Blog</span>-->
    <!--                        </div>-->
    <!--                        <h3 class="blog-title">{{ $post->title }}</h3>-->
    <!--                        <a href="{{ route('blog.detail', $post->slug) }}" class="read-more">-->
    <!--                            Read more <span class="arrow">↗</span>-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                @endforeach-->
    <!--            @endif-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    {{-- ======================= QUICK VIEW MODAL ======================= --}}
    <div id="quickViewModal" class="modal-overlay">
        <div class="modal-content-custom">
            <button class="modal-close-button" onclick="closeModal()">&times;</button>

            <div class="modal-body-custom">
                <div class="modal-image">
                    <img id="modal-image" src="" alt="Product Image">
                </div>
                <div class="modal-details">
                    <h2 id="modal-title">Product Title</h2>
                    <div class="badge-row">
                        <span class="badge-custom">Best Seller</span>
                        <span class="alert-text">⚡ High demand – limited slots available!</span>
                    </div>
                    <p class="price" id="modal-price">£0.00</p>
                    <p class="description" id="modal-description">
                        Product description goes here.
                    </p>

                    <p class="quantity-label">Quantity</p>
                    <div class="quantity-control">
                        <button type="button" onclick="adjustQty(-1)">−</button>
                        <input id="quantity" type="number" value="1" min="1">
                        <button type="button" onclick="adjustQty(1)">+</button>
                    </div>

                    <div class="modal-actions">
                        <button class="btn-modal-primary" id="modal-cart-btn">
                            <i class="fas fa-shopping-cart mr-1"></i> Add to Cart
                        </button>
                        <button class="btn-modal-secondary" id="modal-wishlist-btn">
                            <i class="far fa-heart"></i> Wishlist
                        </button>
                    </div>

                    <button class="buy-now" id="modal-buy-btn">
                        BUY IT NOW
                    </button>

                    <div class="modal-links-row">
                        <a href="javascript:void(0)" id="modal-detail-btn">View full details</a>
                        <a href="javascript:void(0)" onclick="closeModal()">Close</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================= JS FOR QUICK VIEW MODAL ======================= --}}
    <script>
        function openModal(button) {
            const title = button.getAttribute('data-title') || '';
            const price = button.getAttribute('data-price') || '0.00';
            const image = button.getAttribute('data-image') || '';
            const description = button.getAttribute('data-description') || '';
            const cartUrl = button.getAttribute('data-cart') || '#';
            const detailUrl = button.getAttribute('data-detail') || '#';
            const wishlistUrl = button.getAttribute('data-wishlist') || '#';

            const modal = document.getElementById('quickViewModal');
            modal.style.display = 'flex';

            document.getElementById('modal-title').innerText = title;
            document.getElementById('modal-price').innerText = `£ ${price}`;
            document.getElementById('modal-image').src = image;
            document.getElementById('modal-description').innerText = description;

            const qtyInput = document.getElementById('quantity');
            qtyInput.value = 1;

            document.getElementById('modal-cart-btn').onclick = function () {
                const qty = document.getElementById('quantity').value || 1;
                window.location.href = `${cartUrl}?qty=${qty}`;
            };

            document.getElementById('modal-buy-btn').onclick = function () {
                const qty = document.getElementById('quantity').value || 1;
                window.location.href = `${cartUrl}?qty=${qty}&buy_now=1`;
            };

            document.getElementById('modal-wishlist-btn').onclick = function () {
                window.location.href = wishlistUrl;
            };

            document.getElementById('modal-detail-btn').onclick = function () {
                window.location.href = detailUrl;
            };
        }

        function closeModal() {
            document.getElementById('quickViewModal').style.display = 'none';
        }

        // Close on clicking outside content
        document.getElementById('quickViewModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close on ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        function adjustQty(amount) {
            const qtyInput = document.getElementById('quantity');
            let value = parseInt(qtyInput.value || '1', 10) + amount;
            if (isNaN(value) || value < 1) value = 1;
            qtyInput.value = value;
        }
    </script>

@endsection

@push('styles')
    <style>
        /* Additional banner tweaks if needed */
        #Gslider .carousel-inner img {
            max-height: 550px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script>
        /* Isotope (if you are using filter grid anywhere) */
        var $topeContainer = $('.isotope-grid');
        var $filter = $('.filter-tope-group');

        $filter.each(function () {
            $filter.on('click', 'button', function () {
                var filterValue = $(this).attr('data-filter');
                $topeContainer.isotope({filter: filterValue});
            });
        });

        $(window).on('load', function () {
            var $grid = $topeContainer.each(function () {
                $(this).isotope({
                    itemSelector: '.isotope-item',
                    layoutMode: 'fitRows',
                    percentPosition: true,
                    animationEngine: 'best-available',
                    masonry: {
                        columnWidth: '.isotope-item'
                    }
                });
            });
        });

        var isotopeButton = $('.filter-tope-group button');

        $(isotopeButton).each(function () {
            $(this).on('click', function () {
                for (var i = 0; i < isotopeButton.length; i++) {
                    $(isotopeButton[i]).removeClass('how-active1');
                }
                $(this).addClass('how-active1');
            });
        });
    </script>

    <script>
        /* Fullscreen helpers if used anywhere */
        function cancelFullScreen(el) {
            var requestMethod = el.cancelFullScreen || el.webkitCancelFullScreen || el.mozCancelFullScreen || el.exitFullscreen;
            if (requestMethod) {
                requestMethod.call(el);
            } else if (typeof window.ActiveXObject !== "undefined") {
                var wscript = new ActiveXObject("WScript.Shell");
                if (wscript !== null) {
                    wscript.SendKeys("{F11}");
                }
            }
        }

        function requestFullScreen(el) {
            var requestMethod = el.requestFullScreen || el.webkitRequestFullScreen || el.mozRequestFullScreen || el.msRequestFullscreen;
            if (requestMethod) {
                requestMethod.call(el);
            } else if (typeof window.ActiveXObject !== "undefined") {
                var wscript = new ActiveXObject("WScript.Shell");
                if (wscript !== null) {
                    wscript.SendKeys("{F11}");
                }
            }
            return false;
        }
    </script>
@endpush

@push('styles')
    <style>

       :root {
            scroll-timeline-name: imageScroll;
        }

        @scroll-timeline imageScroll {
            source: auto;
            orientation: block;
        }

        /* Fade Up Animation */
        .img-box {
            opacity: 0;
            transform: translateY(60px);
            animation: fadeUp 1s ease forwards;
            animation-timeline: imageScroll;
            animation-fill-mode: both;
        }

        .img-box:nth-child(1) { animation-delay: 0.2s; }
        .img-box:nth-child(2) { animation-delay: 0.4s; }
        .img-box:nth-child(3) { animation-delay: 0.6s; }
        .img-box:nth-child(4) { animation-delay: 0.8s; }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(60px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============================================
        MAIN GALLERY LAYOUT (FULLY RESPONSIVE)
        ============================================ */
        .gallery-container {
            width: 100%;
            max-width: 1400px;
            margin: auto;
            height: calc(50vh - 40px);
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }

        .gallery-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        /* Image Box Styling */
        .img-box {
            overflow: hidden;
            border-radius: 12px;
            position: relative;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: 0.4s;
        }

        /* Hover Effect */
        .img-box:hover img {
            filter: brightness(40%);
            transform: scale(1.05);
        }

        /* ============================================
        LARGE TABLETS (max-width:1100px)
        ============================================ */
        @media (max-width: 1100px) {
            .gallery-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* ============================================
        TABLETS (max-width:900px)
        ============================================ */
        @media (max-width: 900px) {
            .gallery-container {
                grid-template-columns: 1fr;
            }

            .gallery-row {
                grid-template-columns: 1fr 1fr; /* still two columns for tablets */
            }
        }

        /* ============================================
        MOBILE (max-width:600px)
        ============================================ */
        @media (max-width: 600px) {
            .gallery-row {
                grid-template-columns: 1fr; /* one column on mobile */
            }

            .gallery-container {
                padding: 15px;
                gap: 15px;
            }

            .gallery-row {
                gap: 15px;
            }
        }

        /* ============================================
        SMALL MOBILE (max-width:400px)
        ============================================ */
        @media (max-width: 400px) {
            .gallery-container {
                padding: 10px;
            }

            .img-box {
                border-radius: 8px;
            }
        }

    </style>
@endpush


@push('styles')
<style>

        /* --- SCROLL TIMELINE (NO JS) --- */
        @scroll-timeline fadeTimeline {
        source: auto;
        orientation: block;
        }

        /* Base hidden state */
        .fade-left,
        .fade-right {
            opacity: 0;
            animation: fadeSlide 1.2s ease forwards;
            animation-timeline: fadeTimeline;
        }

        /* Slide directions using CSS variable */
        .fade-left {
            --slide: -60px;
        }

        .fade-right {
            --slide: 60px;
        }

        /* Keyframes */
        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateX(var(--slide, 0));
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ================================
        MAIN LAYOUT (FULLY RESPONSIVE)
        ================================ */
        .section-container {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            align-items: center;
            gap: 60px;
            padding: 80px 60px;
            max-width: 1300px;
            margin: auto;
        }

        /* Text Styles */
        .section-title {
            font-size: clamp(24px, 4vw, 36px);
            font-weight: 700;
            line-height: 1.2;
            color: #444;
        }

        .section-text {
            font-size: clamp(10px, 1.4vw, 13px);
            line-height: 1.7;
            color: #555;
            margin-top: 18px;
        }

        /* Image Box */
        .img-box {
            width: 100%;
            background: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }

        .img-box img {
            width: 100%;
            border-radius: 6px;
            display: block;
        }

        /* ================================
        TABLET RESPONSIVE (900px)
        ================================ */
        @media (max-width: 900px) {
            .section-container {
                grid-template-columns: 1fr;
                gap: 40px;
                padding: 50px 25px;
            }

            .img-box {
                padding: 15px;
            }
        }

        /* ================================
        LARGE MOBILE (600px)
        ================================ */
        @media (max-width: 600px) {
            .section-container {
                padding: 40px 18px;
                gap: 30px;
            }

            .section-text {
                font-size: 16px;
            }

            .img-box {
                padding: 12px;
            }
        }

        /* ================================
        SMALL MOBILE (420px)
        ================================ */
        @media (max-width: 420px) {
            .section-container {
                padding: 30px 15px;
            }

            .section-title {
                font-size: 26px;
            }

            .section-text {
                font-size: 15px;
            }
        }

</style>
@endpush