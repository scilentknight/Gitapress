<body>
  <div class="hero-bg">
    <img src="{{ dynamicAsset('public/landing/images/navbar.png') }}" alt="background" class="hero-image">
    <div class="hero-overlay"></div>
    <div class="container-fluid hero-content py-2">
      <!-- Top slogan bar - now centered -->
      <div class="top-bar">
        <span class="slogan">{{ translate('messages.slogan') }}</span>
      </div>
      <!-- Header row -->
      <div class="header-row container">
        <div class="logo-container d-none d-lg-flex">
          <div class="logo-block text-center">
            <a href="{{ route('frontend.index') }}">
              <img src="{{ dynamicAsset('public/landing/images/logo.jpeg') }}" alt="Logo" />
            </a>
          </div>
          <span class="logo-date">{{ translate('messages.logo_date') }}</span>
        </div>
        <div class="header-actions">
            <div class="search-section">
                <div class="search-bar-wrapper">
                    <form method="get" action="{{ route('search.all') }}">
                    <input type="text" name="search" placeholder="{{ translate('messages.search_here...') }}" />
                    <button type="submit"><i class="fa fa-search" aria-hidden="true" style="color: #E7530E;"></i></button>
                    </form>
                </div>
            </div>
            <a class="icon-btn" title="Notifications" data-bs-toggle="offcanvas" href="#notificationsSidebar" role="button" aria-controls="notificationsSidebar">
                <i class="fa fa-bell"></i>
            </a>
            @php
                $currentLocale = app()->getLocale();
                $toggleLocale = $currentLocale === 'ne' ? 'en' : 'ne';
            @endphp
            <a href="{{ route('lang', $toggleLocale) }}" class="lang-btn">
                A<sup>अ</sup>
            </a>
            
            <div class="logo-block text-center">
                <a href="{{ route('frontend.index') }}">
                <img src="{{ dynamicAsset('public/landing/images/gita_press_logo.png') }}" alt="Logo" />
                </a>
            </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Enhanced Navigation Bar -->
<nav class="navbar navbar-expand-lg" style="background: #dc4600;">
    <div class="container-fluid">
        <!-- Brand/Logo -->
        <a class="navbar-brand d-lg-none" href="{{ route('frontend.index') }}">
            <img src="{{ dynamicAsset('public/landing/images/logo.jpg') }}" alt="Logo" width="40" height="40" class="rounded-circle">
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse container" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend.index') ? 'active' : '' }}" aria-current="page" href="{{ route('frontend.index') }}">{{ translate('messages.nav_home') }}</a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('frontend.about-us', 'frontend.pustak-bikri-kendra', 'frontend.prachar-prasar-kendra') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ translate('messages.nav_about_us') }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ request()->routeIs('frontend.about-us') ? 'active' : '' }}" href="{{ route('frontend.about-us') }}">{{ translate('messages.nav_about_dropdown_first') }}</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('frontend.pustak-bikri-kendra') ? 'active' : '' }}" href="{{ route('frontend.pustak-bikri-kendra') }}">{{ translate('messages.nav_about_dropdown_second') }}</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('frontend.prachar-prasar-kendra') ? 'active' : '' }}" href="{{ route('frontend.prachar-prasar-kendra') }}">{{ translate('messages.nav_about_dropdown_third') }}</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend.books-list') ? 'active' : '' }}" href="{{ route('frontend.books-list') }}">{{ translate('messages.nav_books_list') }}</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend.kalyan') ? 'active' : '' }}" href="{{ route('frontend.kalyan') }}">{{ translate('messages.nav_kalyan') }}</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend.gallery') ? 'active' : '' }}" href="{{ route('frontend.gallery') }}">{{ translate('messages.nav_gallery') }} </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend.blog-news') ? 'active' : '' }}" href="{{ route('frontend.blog-news') }}">{{ translate('messages.nav_blog_news') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend.contact-us') ? 'active' : '' }}" href="{{ route('frontend.contact-us') }}">{{ translate('messages.nav_contact_us') }} </a>
                </li>
            </ul>

            <!-- Right-side Buttons -->
            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-light btn-sm text-nowrap"><i class="fa fa-mobile"></i>
                    {{ translate('messages.nav_mobile_app') }}
                </a>
                <a href="#" class="btn btn-outline-light btn-sm text-nowrap"><i class="fa fa-sign-in"></i>
                    {{ translate('messages.nav_sign_in') }}
                </a>
                
                <div class="dropdown">
                    <a class="btn btn-outline-light btn-sm dropdown-toggle text-nowrap {{ request()->routeIs('frontend.about-us', 'frontend.pustak-bikri-kendra', 'frontend.prachar-prasar-kendra') ? 'active' : '' }}" 
                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ translate('messages.quick_links') }}
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="https://www.gitapress.org/" target="_new">
                                {{ translate('messages.gita_press_gorakhpur') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="https://wa.me/qr/6XKCKIQZR3EXA1" target="_new">
                                {{ translate('messages.whatsapp') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="https://www.facebook.com/share/1CB9cbMUsv/?mibextid=qi2Omg" target="_new">
                                {{ translate('messages.facebook') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="https://www.instagram.com/gitapresspustak?igsh=MWQ1OHRwNmV4cXRzbQ==" target="_new">
                                {{ translate('messages.instagram') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="https://youtube.com/@gitapresspustakbikrikendra5207?si=cj8mE3pkDCg-gPEB" target="_new">
                                {{ translate('messages.youtube') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="notificationsSidebar" aria-labelledby="notificationsSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold" id="notificationsSidebarLabel">Blog & News</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        @if(count($blogs) > 0)
            <ul class="list-group list-group-flush">
                @foreach($blogs as $blog)
                <li class="list-group-item">
                    <a href="{{ route('frontend.blog-details', ['slug' => $blog->slug]) }}" class="text-decoration-none text-dark d-block">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong class="d-block">{{ $blog->title }}</strong>
                                <small class="event-time"><i class="far fa-calendar-alt me-1"></i>{{ $blog->created_at->format('Y-m-d') }}</small>
                            </div>
                        </div>
                    </a>
                </li>
                @endforeach
            </ul>
            <div class="p-3">
                <a href="{{ route('frontend.blog-news') }}" class="btn custom-outline-orange view-all-btn">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        @else
            <div class="col-12 text-center py-5">
                <i class="fas fa-newspaper fa-3x mb-3" style="color: #E7530E;"></i>
                <p class="text-muted">No blogs & news found</p>
            </div>
        @endif
    </div>
</div>
