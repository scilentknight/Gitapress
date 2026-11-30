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
    body {
      background: #fff;
      font-family: 'Noto Sans Devanagari', Arial, sans-serif;
      color: #222;
    }
    .detail-container {
      max-width: 850px;
      margin: 40px auto 0 auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(236, 106, 42, 0.11), 0 2px 8px rgba(0,0,0,0.05);
      padding: 0;
    }
    .blog-detail-image {
      width: 100%;
      height: 380px;
      object-fit: cover;
      border-radius: 18px 18px 0 0;
      background: #eee;
    }
    .blog-detail-body {
      padding: 32px 30px 32px 30px;
      margin-bottom: 50px;
    }
    .blog-detail-category {
      display: inline-flex;
      align-items: center;
      font-size: 1rem;
      color: #EC6A2A;
      font-weight: 500;
      background: #FFE3D2;
      border-radius: 16px;
      padding: 4px 14px;
      margin-bottom: 18px;
      gap: 6px;
    }
    .blog-detail-category-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #EC6A2A;
      display: inline-block;
    }
    .blog-detail-title {
      font-size: 2.1rem;
      font-weight: bold;
      margin-bottom: 18px;
      color: #191919;
      line-height: 1.15;
    }
    .blog-meta {
      color: #9d9d9d;
      font-size: 1rem;
      margin-bottom: 22px;
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }
    .blog-meta .meta-icon {
      color: #EC6A2A;
      margin-right: 4px;
      vertical-align: middle;
    }
    .blog-detail-content {
      font-size: 1.15rem;
      line-height: 1.7;
      color: #232323;
      margin-bottom: 24px;
    }
    .blog-detail-content h2,
    .blog-detail-content h3 {
      color: #EC6A2A;
      font-weight: bold;
      margin-top: 1.7em;
      margin-bottom: 0.7em;
    }
    .blog-detail-content img {
      display: block;
      max-width: 100%;
      margin: 20px auto;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(236, 106, 42, 0.08);
    }
    .blog-detail-tags {
      margin-top: 14px;
      gap: 10px;
      display: flex;
      flex-wrap: wrap;
    }
    .blog-detail-tag {
      background: #FEF3EC;
      color: #EC6A2A;
      border-radius: 15px;
      font-size: 0.98rem;
      padding: 5px 16px;
      margin-right: 6px;
      display: inline-block;
    }
    @media (max-width: 991.98px) {
      .detail-container {
        margin: 24px 0 0 0;
      }
      .blog-detail-image {
        height: 260px;
      }
      .blog-detail-body {
        padding: 24px 14px 24px 14px;
      }
      .blog-detail-title {
        font-size: 1.5rem;
      }
    }
    @media (max-width: 575.98px) {
      .detail-container {
        border-radius: 0;
        box-shadow: none;
      }
      .blog-detail-image {
        border-radius: 0;
        height: 180px;
      }
      .blog-detail-body {
        padding: 14px 8px 14px 8px;
      }
    }
  </style>
</head>
<body>
  <div class="container px-0">
    <div class="detail-container">
      <!-- Blog Image -->
      <img src="{{ $blog['image_full_url'] }}" alt="Blog Image" class="blog-detail-image">
      <div class="blog-detail-body">
        <!-- Category -->
        <div class="blog-detail-category">
          <span class="blog-detail-category-dot"></span>
          {{ ucfirst($blog->type) }}
        </div>
        <!-- Blog Title -->
        <div class="blog-detail-title">
          {{ $blog->title }}
        </div>
        <!-- Meta Info -->
        <div class="blog-meta">
          <span>
            <svg class="meta-icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
              <path d="M19 21H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2V3h6v2h2a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z"/>
              <path d="M16 11H8v2h8v-2z"/>
            </svg>
            {{ $blog->created_at->format('Y-m-d') }}
          </span>
          <span>
            <svg class="meta-icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
              <circle cx="12" cy="7" r="4"/>
              <path d="M5.5 21a7.5 7.5 0 0 1 13 0"/>
            </svg>
            गीताप्रेस नेपाल
          </span>
          <!-- <span>
            <svg class="meta-icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
              <path d="M17 1.5V6a2 2 0 0 0 2 2h4"/>
              <path d="M21 8V21a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h10"/>
            </svg>
            ५ मिनेट पढ्न
          </span> -->
        </div>
        <!-- Blog Content -->
        <div class="blog-detail-content">
          {!! $blog->contents !!}
          <!-- <p>
            यहाँ तपाईँको समाचार वा ब्लगको विस्तृत विवरण आउनेछ। यो खण्डमा सामग्री विस्तारका लागि लम्बाइ अनुसार थुप्रै अनुच्छेद, उपशीर्षक, र तस्वीरहरू राख्न सकिन्छ।
          </p>
          <h2>एक उपशीर्षक</h2>
          <p>
            यो एउटा उदाहरण अनुच्छेद हो। यहाँ तपाईंले आफ्नो समाचार वा ब्लगको कथा, विचार, अनुभव, वा जानकारी प्रस्तुत गर्न सक्नुहुन्छ।
          </p>
          <h3>अर्को उपशीर्षक</h3>
          <p>
            थप सामग्री राख्न सकिन्छ। बुलेट लिस्ट, नम्बर लिस्ट, कोड ब्लक, वा अन्य फिचरहरू पनि सजिलै थप्न सकिन्छ।
          </p>
          <ul>
            <li>मुख्य बुँदा १</li>
            <li>मुख्य बुँदा २</li>
          </ul> -->
        </div>
        <!-- Tags -->
        <!-- <div class="blog-detail-tags">
          <span class="blog-detail-tag">#समाचार</span>
          <span class="blog-detail-tag">#ब्लग</span>
          <span class="blog-detail-tag">#नेपाल</span>
        </div> -->
      </div>
    </div>
  </div>

@endsection