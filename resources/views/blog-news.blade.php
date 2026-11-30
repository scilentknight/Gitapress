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
    <h1> ब्लग र समाचार</h1>
  </div>
</section>
<style>
  /* Search bar styling */
  .custom-search-bar {
    border: 2px solid #EC6A2A;
    border-radius: 10px;
    padding: 8px 16px;
    font-size: 1rem;
    width: 100%;
    max-width: 400px;
    outline: none;
    background: #fff;
    color: #333;
  }

  .custom-search-bar::placeholder {
    color: #C7C7C7;
    font-size: 1rem;
  }

  .search-icon-btn,
  .filter-icon-btn {
    border: 2px solid #EC6A2A;
    background: #fff;
    color: #EC6A2A;
    border-radius: 10px;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: 8px;
    transition: background 0.2s;
  }

  .search-icon-btn:hover,
  .filter-icon-btn:hover {
    background: #FEF3EC;
  }

  .blog-filters {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .filter-pill,
  .filter-active {
    border-radius: 24px;
    padding: 6px 18px;
    font-weight: 500;
    font-size: 1.1rem;
    border: none;
    background: #FFE3D2;
    color: #EC6A2A;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    outline: none;
  }

  .filter-active {
    background: #EC6A2A;
    color: #fff;
    font-weight: 600;
    border: none;
  }

  .blog-link {
    text-decoration: none;
  }

  /* Card styling */
  .blog-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 24px;
    transition: box-shadow 0.2s;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
  }

  .blog-card:hover {
    box-shadow: 0 6px 24px rgba(236, 106, 42, 0.15);
  }

  .blog-image {
    width: 100%;
    height: 260px;
    object-fit: cover;
    background: #eee;
  }

  .blog-content {
    padding: 20px 18px 18px 18px;
    display: flex;
    flex-direction: column;
    height: 100%;
    justify-content: flex-end;
  }

  .blog-category {
    color: #9D9D9D;
    font-size: 13px;
    font-weight: 400;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .blog-category-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #EC6A2A;
    margin-right: 4px;
  }

  .blog-title {
    font-size: 1.3rem;
    font-weight: bold;
    color: #1A1A1A;
    margin-bottom: 0;
    line-height: 1.2;
    font-family: 'Noto Sans Devanagari', Arial, sans-serif;
  }

  @media (max-width: 991.98px) {
    .blog-image {
      height: 200px;
    }
  }

  @media (max-width: 767.98px) {
    .blog-image {
      height: 300px;
    }

    .blog-content {
      padding: 14px 10px 14px 10px;
    }

    .custom-search-bar {
      max-width: 200px;
    }
  }

  @media (max-width: 575.98px) {
    .blog-card {
      margin-bottom: 16px;
    }

    .blog-image {
      height: 120px;
    }
  }
</style>

<div class="container-fluid py-4 container">
  <!-- Search and filter row -->
  <form method="GET" action="{{ route('frontend.blog-news') }}">
    <div class="row mb-4 align-items-center">
      <div class="col-lg-7 col-md-12 mb-2 mb-lg-0 d-flex align-items-center">
        <input type="text" name="search" value="{{ request('search') }}" class="custom-search-bar" placeholder="यहाँ खोज्नुहोस्..">
        <button class="search-icon-btn ms-2" aria-label="search">
          <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
        </button>
      </div>
      <div class="col-lg-5 col-md-12 mt-2 mt-lg-0">
        <div class="blog-filters">
          <button type="submit" name="type" value="" class="filter-pill {{ request('type') == '' ? 'filter-active' : '' }}">{{ request('type') == '' ? '✓ ' : '' }} सबै</button>
          <button type="submit" name="type" value="news" class="filter-pill {{ request('type') == 'news' ? 'filter-active' : '' }}">{{ request('type') == 'news' ? '✓ ' : '' }} समाचार</button>
          <button type="submit" name="type" value="blog" class="filter-pill {{ request('type') == 'blog' ? 'filter-active' : '' }}">{{ request('type') == 'blog' ? '✓ ' : '' }} ब्लग</button>
        </div>
      </div>
    </div>
  </form>

  <!-- Blog/news grid -->
  <div class="row gy-4">
    @if(count($blogs) > 0)
      @foreach($blogs as $blog)
      <div class="col-md-6 col-lg-3">
        <a href="{{ route('frontend.blog-details', ['slug' => $blog->slug]) }}" class="blog-link">
          <div class="blog-card">
            <img src="{{ $blog['image_full_url'] }}" alt="Blog News" class="blog-image">
            <div class="blog-content">
              <div class="blog-category d-flex justify-content-between align-items-center">
                <div class="blog-category">
                  <span class="blog-category-dot"></span>
                  {{ ucfirst($blog->type) }}
                </div>
                <div class="blog-date" style="font-size: 14px; color: #666;">{{ $blog->created_at->format('Y-m-d') }}</div>
              </div>
              <div class="blog-title">{{ $blog->title }}</div>
            </div>
          </div>
        </a>
      </div>
      @endforeach

      <div class="col-12 d-flex justify-content-center mt-4">
        {{ $blogs->links('pagination::bootstrap-5') }}
      </div>  
    @else
      <div class="col-12 text-center py-5">
        <i class="fas fa-newspaper fa-3x mb-3" style="color: #E7530E;"></i>
        <p class="text-muted">No blogs & news found</p>
      </div>
    @endif
  </div>
</div>

@endsection