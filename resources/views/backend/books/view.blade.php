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
                  <h5 class="card-title">Book Details</h5>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label ">Book Code</div>
                  <div class="col-lg-6 col-md-6">{{ $book->book_code ?? 'Not available' }}</div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Book Name</div>
                  <div class="col-lg-6 col-md-6">{{ $book->book_name }}</div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Category</div>
                  <div class="col-lg-6 col-md-6">{{ $book->category->category_name ?? 'Not available' }}</div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Guru/Writer</div>
                  <div class="col-lg-6 col-md-6">{{ $book->guru->name ?? 'Not available' }}</div>
                </div>
                
                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Language</div>
                  <div class="col-lg-6 col-md-6">{{ $book->language->name ?? 'Not available' }}</div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Book Cover</div>
                  <div class="col-lg-6 col-md-6">
                    @if (!empty($book->book_cover))
                      <img src="{{ $book['image_full_url'] }}" style="max-width: 200px; margin-top: 10px;" />
                    @else
                      No Book Cover Available
                    @endif
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-6 label">Book File</div>
                  <div class="col-lg-6 col-md-6">
                    @if (!empty($book->book_file))
                    <embed
                      src="{{ $book['file_full_url'] }}"
                      width="100%"
                      height="400px"
                      type="application/pdf">
                    @else
                      No File available
                    @endif
                  </div>
                </div>

                <div class="text-center">
                  <form method="GET" action="{{ route('backend.books.index') }}">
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