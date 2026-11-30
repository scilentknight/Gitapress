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
        <h1>{{ $book->book_name }}</h1>
    </div>
</section>

<div class="container">
    <style>
        .book-container {
            margin-top: 30px;
            margin-bottom: 50px;
        }
        
        .book-image-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            height: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        
        .book-image-card img {
            width: auto;
            max-width: 100%;
            height: auto;
            max-height: 100%;
            object-fit: contain;
            padding: 20px;
        }
        
        .book-actions {
            top: 15px;
            left: 15px;
            z-index: 10;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.8);
            color: #333;
            border: none;
            margin-right: 8px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .action-btn:hover {
            background-color: white;
            transform: scale(1.1);
        }
        
        .action-btn.wishlist {
            color: #ff6b6b;
        }
        
        .book-details-card {
            position: relative;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            height: 50%;
            background-color: white;
        }
        
        .book-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .book-category {
            display: inline-block;
            background-color: var(--secondary-color);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .book-author {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 15px;
        }
        
        .book-author a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .book-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 20px 0;
        }
                
        .btn-add-to-cart {
            background-color: var(--primary-color);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            width: 100%;
            margin-top: 15px;
        }
        
        .btn-add-to-cart:hover {
            background-color: #3a5ccc;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 40px 0 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        .similar-books-container {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .similar-book-col {
            padding: 0 10px;
            margin-bottom: 20px;
        }
        
        .similar-book-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .similar-book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .similar-book-img-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .similar-book-img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        
        .similar-book-body {
            padding: 15px;
            flex-grow: 1;
        }
        
        .similar-book-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: 2.8em;
            line-height: 1.4em;
        }
        
        .similar-book-price {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .similar-book-wishlist {
            color: #ccc;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .similar-book-wishlist:hover, .similar-book-wishlist.active {
            color: var(--accent-color);
        }
        
        .book-author, .book-code, .book-price {
            font-size: 15px;
            color: #555;
            margin-top: 2px;
        }
        
        @media (max-width: 992px) {
            .book-image-card {
                min-height: 350px;
            }
            
            .similar-book-img-container {
                height: 180px;
            }
        }
        
        @media (max-width: 768px) {
            .book-title {
                font-size: 1.6rem;
            }
            
            .book-price {
                font-size: 1.5rem;
            }
            
            .book-image-card {
                min-height: 300px;
            }
            
            .similar-book-img-container {
                height: 160px;
            }
        }
        
        @media (max-width: 576px) {
            .book-image-card {
                margin-bottom: 20px;
                min-height: 250px;
            }
            
            .book-title {
                font-size: 1.4rem;
            }
            
            .book-price {
                font-size: 1.3rem;
            }
            
            .similar-book-col {
                flex: 0 0 50%;
                max-width: 50%;
            }
            
            .similar-book-img-container {
                height: 150px;
                padding: 15px;
            }
            
            .similar-book-title {
                font-size: 0.9rem;
                min-height: 2.6em;
            }
        }
        
        @media (max-width: 400px) {
            .similar-book-col {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .similar-book-img-container {
                height: 180px;
            }
        }
    </style>

    <div class="container book-container">
        <div class="row">
            <!-- Book Image Card -->
            <div class="col-lg-5 col-md-6 mb-4 mb-md-0">
                <div class="book-image-card">
                    <img src="{{ $book['image_full_url'] }}" alt="{{ $book->book_name }}" class="img-fluid">
                </div>
            </div>
            
            <!-- Book Details Card -->
            <div class="col-lg-7 col-md-6">
                <div class="book-details-card">
                    <h1 class="book-title">{{ $book->book_name }}</h1>
                    @if ($book->category)<span class="book-category">{{ $book->category->category_name }}</span>@endif
                    @if ($book->guru)<p class="book-author">by <a href="#">{{ $book->guru->name }}</a></p>@endif
                    
                    @if ($book->language)<p class="text-muted">Language: {{ $book->language->name }}</p>@endif
                    
                    <div class="book-actions d-flex mt-3">
                        <button class="action-btn share me-2" title="Share">
                            <i class="fas fa-share-alt"></i>
                        </button>
                        <!-- <button class="action-btn wishlist" title="Add to Wishlist">
                            <i class="fas fa-heart"></i>
                        </button> -->
                    </div>
                    <!-- <button class="btn btn-add-to-cart">
                        <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                    </button> -->
                </div>
            </div>
        </div>
        
        <!-- Similar Books Section -->
        @if (count($similarbooks) > 0)
            <h2 class="section-title">Similar Books</h2>
            <div class="row similar-books-container">
                @foreach ($similarbooks as $similarbook)
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 similar-book-col">
                    <a href="{{ route('frontend.book-details', ['id' => $similarbook->id]) }}" style="text-decoration: none;">
                        <div class="similar-book-card">
                            <div class="similar-book-img-container">
                                <img src="{{ $similarbook['image_full_url'] }}" alt="{{ $similarbook->book_name }}" class="similar-book-img">
                            </div>
                            <div class="similar-book-body">
                                <h5 class="similar-book-title">{{ $similarbook->book_name }}</h5>
                                @if($similarbook->guru)
                                    <div class="book-author">{{ $similarbook->guru->name ?? 'Not available' }}</div>
                                @endif
                                <div class="book-code">Code.: {{ $similarbook->book_code }}</div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection