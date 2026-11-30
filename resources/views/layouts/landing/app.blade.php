<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ translate('main_title') }}</title>
    <link rel="shortcut icon" href="">
    <link rel="icon" type="image/x-icon" href="{{ $landing_data['company_logo_header'] }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/footer.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/carousel.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/marquee.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/about.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/info-card.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/contact-us.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/home-testimonial.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset('public/landing/css/chairperson-message.css') }}">
  </head>

  <body>
    @include('layouts.landing.partials.navbar')
    <div class="mb-4"></div>
      @yield('content')

      <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">

            <div class="modal-header">
              <h5 class="modal-title" id="feedbackModalLabel">Notification</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
              @if (session('success'))
                <div class="alert alert-success mb-0">
                  {{ session('success') }}
                </div>
              @endif

              @if ($errors->any())
                <div class="alert alert-danger mb-0">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif
            </div>

          </div>
        </div>
      </div>

    @include('layouts.landing.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ dynamicAsset('public/landing/js/home_testimonial.js') }}"></script>
    <script>
      document.querySelector('a[href="#top"]').addEventListener('click', function(e) {
          e.preventDefault();
          window.scrollTo({
              top: 0,
              behavior: 'smooth'
          });
      });
    </script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        @if(session('success') || $errors->any())
          const feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
          feedbackModal.show();
        @endif
      });
    </script>
  </body>

</html>