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
        <h1>Search Results for: "{{ $query }}"</h1>
    </div>
</section>

<div class="container search-results-container">
    
    <div class="results-grid">
        @if($books->isNotEmpty())
        <div class="results-section">
            <div class="section-header">
                <svg class="section-icon" viewBox="0 0 24 24">
                    <path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm0 18H6V4h2v8l2.5-1.5L13 12V4h5z"/>
                </svg>
                <h2 class="section-title">Books</h2>
            </div>
            <ul class="results-list">
                @foreach($books as $book)
                <li class="result-item">
                    <a href="{{ route('frontend.book-details', ['id' => $book->id]) }}" class="result-link">
                        <span class="link-text">{{ $book->book_name }}</span>
                        <small class="text-muted d-block">Code: {{ $book->book_code }}</small>
                        <svg class="arrow-icon" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($news->isNotEmpty())
        <div class="results-section">
            <div class="section-header">
                <svg class="section-icon" viewBox="0 0 24 24">
                    <path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7z"/>
                </svg>
                <h2 class="section-title">Blog & News</h2>
            </div>
            <ul class="results-list">
                @foreach($news as $newsItem)
                <li class="result-item">
                    <a href="{{ route('frontend.blog-details', ['slug' => $newsItem->slug]) }}" class="result-link">
                        <span class="link-text">{{ $newsItem->title }}</span>
                        <small class="text-muted d-block">Date Published: {{ $newsItem->created_at->format('Y-m-d') }}</small>
                        <svg class="arrow-icon" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    @if($books->isEmpty() && $news->isEmpty())
    <div class="empty-state">
        <i class="fas fa-frown fa-3x mb-3" style="color: #E7530E;"></i>
        <h3>No results found</h3>
        <p>Try different search terms</p>
    </div>
    @endif
</div>

<style>
.search-results-container {
    margin: 2rem auto;
    padding: 0 1.5rem;
}

.search-results-title {
    font-size: 1.8rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 2rem;
    text-align: center;
}

.results-grid {
    display: grid;
    gap: 2rem;
}

.results-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    overflow: hidden;
    border: 1px solid #f0f0f0;
}

.section-header {
    display: flex;
    align-items: center;
    padding: 1.25rem 1.5rem;
    background-color: #fff9f6;
    border-bottom: 1px solid #f0f0f0;
}

.section-icon {
    width: 20px;
    height: 20px;
    fill: #E7530E;
    margin-right: 12px;
}

.section-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #E7530E;
    margin: 0;
}

.results-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.result-item {
    border-bottom: 1px solid #f5f5f5;
}

.result-item:last-child {
    border-bottom: none;
}

.result-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    text-decoration: none;
    color: #333;
    transition: all 0.2s ease;
}

.result-link:hover {
    background-color: #fff5f0;
}

.result-link:hover .link-text {
    color: #E7530E;
}

.link-text {
    font-size: 1rem;
    transition: color 0.2s ease;
}

.arrow-icon {
    width: 18px;
    height: 18px;
    stroke: #999;
    transition: stroke 0.2s ease;
}

.result-link:hover .arrow-icon {
    stroke: #E7530E;
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.empty-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 1rem;
    fill: #ddd;
}

.empty-state h3 {
    font-size: 1.2rem;
    color: #555;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #888;
    margin: 0;
}
</style>

@endsection