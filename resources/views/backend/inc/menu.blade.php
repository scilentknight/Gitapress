
<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <form method="get" action="{{ route('backend.dashboard') }}">
      <button type="submit" class="logo d-flex align-items-center" style="border:none; background:transparent;"><img src="{{ $landing_data['company_logo_header'] }}" alt=""></button>
    </form>

    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>

  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

      <li class="nav-item dropdown pe-3">

        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          <img src="{{ Auth::user()->image_full_url }}" alt="Profile" class="rounded-circle">
          <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
        </a>

        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
            <h6>{{ Auth::user()->name }}</h6>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <form method="get" action="{{ route('backend.profile.profile') }}">
              @csrf
              <button type="submit" class="dropdown-item d-flex align-items-center {{ request()->routeIs('backend.profile.profile') ? 'active' : '' }}"><i class="fa fa-user"></i>My profile</></button>
            </form>
          </li>

          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a type="submit" class="dropdown-item d-flex align-items-center {{ request()->routeIs('backend.website.setting') ? 'active' : '' }}" href="{{ route('backend.website.setting') }}"><i class="fa fa-cog"></i>System Settings</a>
          </li>

          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a type="submit" class="dropdown-item d-flex align-items-center {{ request()->routeIs('backend.website.carousel') ? 'active' : '' }}" href="{{ route('backend.website.carousel') }}"><i class="fa fa-sliders"></i>Carousel</a>
          </li>

          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="#" data-bs-toggle="modal" data-bs-target="#logoutmodal"><i class="fa fa-sign-out"></i>Logout</a>
          </li>

        </ul>
      </li>

    </ul>
  </nav>

</header>


<!--Users Logout Modal-->
<div class="modal fade" id="logoutmodal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <b>Are you sure you want to Logout?</b>

      </div>

      <div class="modal-footer">
        <form id="frm-logout" action="{{ route('admin.log.out') }}" method="POST" style="display: none;">
          @csrf
        </form>
        <button type="button" class="btn btn-primary" onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">Logout</button>

        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
</div>

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('backend.dashboard') ? '' : 'collapsed' }}" style="border:none" href="{{ route('backend.dashboard') }}"><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
    </li>
    
    <li>
      <a class="nav-link {{ request()->routeIs('backend.categories.index') ? '' : 'collapsed' }}" style="border:none" href="{{ route('backend.categories.index') }}"><i class="fa fa-list"></i><span>Categories</span></a>
    </li>
    
    <li>
      <a class="nav-link {{ request()->routeIs('backend.guru.index') ? '' : 'collapsed' }}" style="border:none" href="{{ route('backend.guru.index') }}"><i class="fa fa-users"></i><span>Guru</span></a>
    </li>

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('backend.books.index') || request()->routeIs('backend.books.new') || request()->routeIs('backend.books.edit') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#books-submenu" aria-expanded="false">
        <i class="fa fa-book"></i><span>Books</span><i class="fa fa-chevron-down ms-auto"></i>
      </a>
      <ul id="books-submenu" class="nav-content collapse {{ request()->routeIs('backend.books.index') || request()->routeIs('backend.books.new') || request()->routeIs('backend.books.edit') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
        <li>
          <a href="{{ route('backend.books.new') }}" class="{{ request()->routeIs('backend.books.new') ? 'active' : '' }}">
            <i class="fa fa-circle"></i><span>Add Book</span>
          </a>
        </li>
        <li>
          <a href="{{ route('backend.books.index') }}" class="{{ request()->routeIs('backend.books.index') || request()->routeIs('backend.books.edit') ? 'active' : '' }}">
            <i class="fa fa-circle"></i><span>Books List</span>
          </a>
        </li>
      </ul>
    </li>
    
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('backend.magazines.index') || request()->routeIs('backend.magazines.new') || request()->routeIs('backend.magazines.edit') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#magazines-submenu" aria-expanded="false">
        <i class="fa fa-book"></i><span>Magazines</span><i class="fa fa-chevron-down ms-auto"></i>
      </a>
      <ul id="magazines-submenu" class="nav-content collapse {{ request()->routeIs('backend.magazines.index') || request()->routeIs('backend.magazines.new') || request()->routeIs('backend.magazines.edit') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
        <li>
          <a href="{{ route('backend.magazines.new') }}" class="{{ request()->routeIs('backend.magazines.new') ? 'active' : '' }}">
            <i class="fa fa-circle"></i><span>Add Magazine</span>
          </a>
        </li>
        <li>
          <a href="{{ route('backend.magazines.index') }}" class="{{ request()->routeIs('backend.magazines.index') || request()->routeIs('backend.magazines.edit') ? 'active' : '' }}">
            <i class="fa fa-circle"></i><span>Magazines List</span>
          </a>
        </li>
      </ul>
    </li>
    
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('backend.news.index') || request()->routeIs('backend.news.new') || request()->routeIs('backend.news.edit') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#news-submenu" aria-expanded="false">
        <i class="fa fa-book"></i><span>Blog & News</span><i class="fa fa-chevron-down ms-auto"></i>
      </a>
      <ul id="news-submenu" class="nav-content collapse {{ request()->routeIs('backend.news.index') || request()->routeIs('backend.news.new') || request()->routeIs('backend.news.edit') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
        <li>
          <a href="{{ route('backend.news.new') }}" class="{{ request()->routeIs('backend.news.new') ? 'active' : '' }}">
            <i class="fa fa-circle"></i><span>Add Blog / News</span>
          </a>
        </li>
        <li>
          <a href="{{ route('backend.news.index') }}" class="{{ request()->routeIs('backend.news.index') || request()->routeIs('backend.news.edit') ? 'active' : '' }}">
            <i class="fa fa-circle"></i><span>Blog & News List</span>
          </a>
        </li>
      </ul>
    </li>

    <li>
      <a class="nav-link {{ request()->routeIs('backend.audio.index') ? '' : 'collapsed' }}" style="border:none" href="{{ route('backend.audio.index') }}"><i class="fa fa-file-audio-o"></i><span>Audios</span></a>
    </li>
    
    <li>
      <a class="nav-link {{ request()->routeIs('backend.video.index') ? '' : 'collapsed' }}" style="border:none" href="{{ route('backend.video.index') }}"><i class="fa fa-video-camera"></i><span>Videos</span></a>
    </li>

    <li>
      <a class="nav-link {{ request()->routeIs('backend.inquiries.index') ? '' : 'collapsed' }}" style="border:none" href="{{ route('backend.inquiries.index') }}"><i class="fa fa-inbox"></i><span>Inquiries</span></a>
    </li>

  </ul>

</aside>