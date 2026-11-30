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
            <h1>गीताप्रेसद्वारा प्रकाशित उपलब्ध पुस्तकहरुको सूची</h1>
        </div>
    </section>
    <style>

.main-bg {
    background: #faf9f7;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.row.g-0 {
    display: flex;
    flex: 1;
    flex-wrap: nowrap; /* Prevent wrapping on larger screens */
}
main.col-10 {
    flex-grow: 1;
    overflow-x: hidden; /* Prevent horizontal scroll */
}
/* Sidebar */
.sidebar-bg {
    background: #fff9f5;
    border-right: 1.5px solid #f2e9e1;
    min-width: 240px;
    max-width: 270px;    
    flex-shrink: 0; /* Prevent sidebar from shrinking */
    /* position: sticky; */
    /* top: 0; */
    /* height: auto; */
    overflow-y: visible;
}
.sidebar-border-end {
    border-right: 1.5px solid #f2e9e1;
}
.sidebar-wrapper {
    min-width: 200px;
    max-width: 270px;
}
.sidebar-header {
    font-size: 19px;
    font-weight: 600;
    color: #ea7b22;
    border-bottom: 1.5px solid #f2e9e1;
    padding-bottom: 18px;
}
.sidebar-title {
    color: #ea7b22;
    font-weight: 600;
    font-size: 18px;
}
.sidebar-section {
    margin-bottom: 1.4rem;
}
.sidebar-label {
    font-size: 16px;
    font-weight: 600;
    color: #3b221a;
    margin-bottom: 0.6rem;
}
.sidebar-section .form-check-label {
    font-size: 16px;
    color: #5c5c5c;
    margin-left: 0.2rem;
}
.sidebar-section .form-check-input {
    border-radius: 4px;
    border: 1.5px solid #b7b7b7;
    width: 16px;
    height: 16px;
}
.sidebar-section .form-check-input:checked {
    background-color: #ea7b22;
    border-color: #ea7b22;
}
.dropdown-arrow {
    font-size: 12px;
    color: #b7b7b7;
    margin-left: 5px;
}

/* Topbar */
.topbar {
    background: #fff;
    border-bottom: 1.5px solid #f2e9e1;
    min-height: 62px;
    position: sticky;
    top: 0;
    z-index: 10;
}
.topbar-title {
    font-size: 20px;
    font-weight: 600;
    color: #ea7b22;
}
.topbar-count {
    color: #d0231e;
    font-weight: 600;
}
.search-section .search-bar {
    max-width: 350px;
    min-width: 200px;
}
.search-bar .form-control {
    border-radius: 8px 0 0 8px!important;
    border: 1.5px solid #ea7b22;
    border-right: none;
    font-size: 16px;
    background: #fff9f5;
    box-shadow: none;
    padding: 7px 12px;
    height: 38px;
}
.search-bar .input-group-text {
    background: #fff9f5;
    border: 1.5px solid #ea7b22;
    border-left: none;
    border-radius: 0 8px 8px 0!important;
    color: #ea7b22;
    padding: 0 13px;
    font-size: 19px;
}
.btn-filter {
    background: #fff;
    border: 1.5px solid #ea7b22;
    color: #ea7b22;
    border-radius: 8px;
    padding: 0 9px;
    font-size: 22px;
    height: 38px;
    transition: background 0.1s;
}
.btn-filter:hover {
    background: #ea7b22;
    color: #fff;
}
.btn-primary, .btn-outline-primary, .active-btn {
    border-radius: 20px;
    font-size: 15px;
    font-weight: 500;
    padding: 5px 18px;
    min-width: 70px;
}
.btn-primary, .active-btn {
    background: #ea7b22;
    border-color: #ea7b22;
    color: #fff;
}
.btn-outline-primary {
    background: #fff;
    color: #ea7b22;
    border: 1.5px solid #ea7b22;
}
.btn-outline-primary:hover, .btn-outline-primary.active {
    background: #ea7b22;
    color: #fff;
    border-color: #ea7b22;
}

/* Books grid */
.books-grid {
    background: #faf9f7;
    min-height: 650px;
}
.book-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 2px 18px 0 rgba(56, 25, 0, 0.07), 0 1.5px 7px 0 rgba(0,0,0,0.07);
    transition: box-shadow 0.2s, transform 0.18s;
    padding: 18px 16px 14px 16px;
    margin-bottom: 0.7rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.book-card:hover {
    box-shadow: 0 4px 30px 0 rgba(56,25,0,0.13), 0 2px 9px 0 rgba(0,0,0,0.10);
    transform: translateY(-3px) scale(1.01);
}
.book-img-wrap {
    text-align: center;
    margin-bottom: 10px;
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.book-img-wrap img {
    max-width: 100%;
    max-height: 162px;
    margin: 0 auto;
    display: block;
    box-shadow: 0 1.5px 10px 0 rgba(56, 25, 0, 0.09);
    border-radius: 4px;
    background: #fff7f2;
}
.book-info {
    font-size: 15px;
    color: #3b221a;
    margin-bottom: 10px;
}
.book-title {
    font-weight: 600;
    font-size: 16px;
    color: #1a1a1a;
}
.book-author, .book-code, .book-price {
    font-size: 15px;
    color: #555;
    margin-top: 2px;
}
.book-card-footer {
    margin-top: auto;
}
.book-cart-btn {
    border-radius: 8px;
    background: #f6f6f6;
    color: #b48441;
    border: 1px solid #ece0d5;
    font-size: 15px;
    font-weight: 600;
    transition: background 0.17s;
}
.book-cart-btn:hover {
    background: #ffefe0;
    color: #ea7b22;
    border: 1px solid #ea7b22;
}

/* Responsive */
@media (max-width: 1400px) {
    .col-xxl-2 { flex: 0 0 auto; width: 24.9%; }
}
@media (max-width: 1200px) {
    .col-xl-3 { flex: 0 0 auto; width: 33.33%; }
}
@media (max-width: 992px) {
    .col-lg-4 { flex: 0 0 auto; width: 50%; }
    .sidebar-bg { display: none; }
    main.col-10 { flex: 0 0 auto; width: 100%; }
}
@media (max-width: 600px) {
    .col-md-6, .col-12 { flex: 0 0 auto; width: 100%; }
    .search-bar { max-width: 100%; }
}

::-webkit-scrollbar {
    width: 7px;
    background: #f9e9d7;
    border-radius: 4px;
}
::-webkit-scrollbar-thumb {
    background: #f2e2c6;
    border-radius: 4px;
}
@media (max-width: 992px) {
    .sidebar-bg { 
        display: none;
    }
    main.col-10 { 
        width: 100%;
    }
    .row.g-0 {
        flex-wrap: wrap; /* Allow wrapping on mobile */
    }
}
    </style>

    <div class="container-fluid g-0 main-bg container">
        <div class="row d-flex g-0">
            <!-- Sidebar -->
            <aside class="col-2 sidebar-bg vh-100 sidebar-border-end px-0">
                <div class="sidebar-wrapper py-3 h-100 d-flex flex-column">
                    <div class="sidebar-header px-4 mb-4">
                        <span class="sidebar-title">{{ translate('messages.books_filter') }}</span>
                    </div>
                    <div class="sidebar-section px-4 mb-3">
                        <div class="sidebar-label mb-2">{{ translate('messages.language') }}</div>
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="nepali"><label class="form-check-label" for="nepali">{{ translate('messages.nepali') }}</label></div>
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="sanskrit"><label class="form-check-label" for="sanskrit">{{ translate('messages.sanskrit') }}</label></div>
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="hindi"><label class="form-check-label" for="hindi">{{ translate('messages.hindi') }}</label></div>
                        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="english"><label class="form-check-label" for="english">{{ translate('messages.english') }}</label></div>
                    </div>
                    <div class="sidebar-section px-4 mb-3">
                        <div class="sidebar-label d-flex justify-content-between align-items-center mb-2">
                            <span>{{ translate('messages.guru') }}</span>
                        </div>
                        @foreach($gurus as $guru)
                            <div class="form-check mb-2">
                                <input value="{{ $guru->id }}" class="form-check-input" type="checkbox" id="guru_{{ $guru->id }}">
                                <label class="form-check-label" for="guru_{{ $guru->id }}">{{ $guru->name }}</label>
                            </div>
                        @endforeach
                    </div>

                    <div class="sidebar-section px-4 mb-3">
                        <div class="sidebar-label mb-2">{{ translate('messages.categories') }}</div>
                        @foreach($categories as $category)
                            <div class="form-check mb-2">
                                <input class="form-check-input" value="{{ $category->id }}" type="checkbox" id="category_{{ $category->id }}">
                                <label class="form-check-label" for="category_{{ $category->id }}">{{ $category->category_name }}</label>
                            </div>
                        @endforeach
                    </div>

                </div>
            </aside>

            <!-- Main content -->
            <main class="col-10 px-0">
                <!-- Top bar -->
                <div class="topbar d-flex align-items-center px-4 py-2 justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="topbar-title me-4">{{ translate('messages.total_books:') }} <span class="topbar-count">{{ $books_count }} </span></span>
                    </div>
                    <div class="d-flex align-items-center flex-grow-1 ms-4 search-section">
                        <form method="GET" action="{{ route('frontend.books-list') }}">
                            <div class="input-group search-bar">
                                <input class="form-control" name="search" value="{{ request('search') }}" type="text" placeholder="{{ translate('messages.search_here...') }}" aria-label="Search">
                                <span class="input-group-text search-icon"><i class="fa fa-search"></i></span>
                            </div>
                        </form>
                        <!-- <button class="btn btn-filter ms-2"><i class="bi bi-funnel"></i></button>
                        <button class="btn btn-primary btn-sm ms-2 active-btn">सबै</button>
                        <button class="btn btn-outline-primary btn-sm ms-2">निःशुल्क</button>
                        <button class="btn btn-outline-primary btn-sm ms-2">मूल्य पुस्तक</button> -->
                    </div>
                </div>
                <!-- Books grid -->
                <div class="books-grid px-4 py-3">
                    <div class="row g-4">
                       @if($books->count() > 0)
                            @foreach($books as $book)
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                                    <a href="{{ route('frontend.book-details', ['id' => $book->id]) }}" style="text-decoration: none;">
                                    <div class="book-card">
                                        <div class="book-img-wrap">
                                            <img src="{{ $book['image_full_url'] }}" alt="{{ $book->book_name }}">
                                        </div>
                                        <div class="book-info">
                                            <div class="book-title">{{ $book->book_name }}</div>
                                            @if($book->guru)
                                                <div class="book-author">{{ $book->guru->name ?? 'Not available' }}</div>
                                            @endif
                                            <div class="book-code">Code.: {{ $book->book_code }}</div>
                                        </div>
                                        <!-- <div class="book-card-footer">
                                            <button class="btn btn-light btn-sm w-100 book-cart-btn"><i class="bi bi-cart"></i> कार्टमा थप्नुहोस्</button>
                                        </div> -->
                                    </div>
                                    </a>
                                </div>
                            @endforeach
                            <div class="col-12 d-flex justify-content-center mt-4">
                                {{ $books->links('pagination::bootstrap-5') }}
                            </div>
                        @else
                            <div class="col-12 text-center py-5">
                                <i class="fas fa-book-open fa-3x mb-3" style="color: #E7530E;"></i>
                                <p class="text-muted">No Books found</p>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

@endsection