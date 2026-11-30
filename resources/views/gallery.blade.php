@extends('layouts.landing.app')
@section('home','active')

@section('content')

    <!-- Hero Section -->
    <section class="contact-us-contact-hero">
        <div class="contact-us-hero-background">
            <!-- Background image from URL -->
            <img src="{{ dynamicAsset('public/landing/images/mahabharat.jpg') }}" alt="Background">
        </div>
        <div class="contact-us-hero-overlay"></div>
        <div class="contact-us-hero-content">
            <h1>ग्यालेरी</h1>
        </div>
    </section>
    
<style>
    .gallery-img-card {
        border-radius: 4px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 220px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .gallery-img-card img {
        object-fit: contain;
        width: 100%;
        height: 100%;
        transition: none !important;
    }
    @media (max-width: 991.98px) {
        .gallery-img-card {
            height: 160px;
        }
    }
    @media (max-width: 767.98px) {
        .gallery-img-card {
            height: 220px;
            margin-left: auto;
            margin-right: auto;
            width: 100%;
        }
    }
</style>

<div class="container py-4">
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/1.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/2.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/3.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/4.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/5.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/6.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/7.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/8.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/9.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/10.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/11.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/12.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/13.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/14.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/15.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/16.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/17.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/18.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/19.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/20.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/21.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/22.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/23.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/24.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/25.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/26.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/27.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/28.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/29.jpeg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/30.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/31.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/32.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/33.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/34.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/35.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/36.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/37.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/38.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/39.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/40.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/41.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/42.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/43.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/44.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/45.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/46.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/47.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/48.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/49.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/50.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/51.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/52.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/53.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/54.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/55.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/56.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/57.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/58.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/59.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/60.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/61.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/62.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/63.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/64.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/65.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/66.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/67.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/68.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/69.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/70.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/71.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/72.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/73.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/74.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/75.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/76.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="gallery-img-card">
                <img src="{{ dynamicAsset('public/landing/images/gallery/77.jpg') }}" alt="Gallery Image 1">
            </div>
        </div>

    </div>
</div>

@endsection