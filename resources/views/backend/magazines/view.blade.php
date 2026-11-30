@extends('backend.layout.master')
@section('content')

<section class="section profile">
  <div class="container">
    <div class="row justify-content-center">

      <div class="col-xl-6">

        <div class="card mb-6">
          <div class="card-body pt-3">
            <div class="tab-content pt-2">

              <div class="tab-pane fade show active profile-overview" id="profile-overview">

                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <h5 class="card-title">Magazine Details</h5>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Year</div>
                  <div class="col-lg-6 col-md-6">{{ $magazine->year->year ?? 'Not available' }}</div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Month</div>
                  <div class="col-lg-6 col-md-6">{{ $magazine->month->month_name ?? 'Not available' }}</div>
                </div>
                
                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Name</div>
                  <div class="col-lg-6 col-md-6">{{ $magazine->magazine_name ?? 'Not available' }}</div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Magazine Cover</div>
                  <div class="col-lg-6 col-md-6">
                    @if (!empty($magazine->cover_page))
                      <img src="{{ $magazine['image_full_url'] }}" style="max-width: 200px; margin-top: 10px;" />
                    @else
                      No Magazine Cover Available
                    @endif
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Magazine File</div>
                  <div class="col-lg-6 col-md-6">
                    @if (!empty($magazine->file))
                    <embed
                      src="{{ $magazine['file_full_url'] }}"
                      width="100%"
                      height="400px"
                      type="application/pdf">
                    @else
                      No File available
                    @endif
                  </div>
                </div>

                <div class="text-center">
                  <form method="GET" action="{{ route('backend.magazines.index') }}">
                    <div class="text-center">
                      <button type="submit" class="btn btn-secondary">Back </button>
                    </div>
                  </form>
                </div>

              </div>


            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>


@endsection