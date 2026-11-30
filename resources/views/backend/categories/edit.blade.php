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
                                    <h5 class="card-title">Edit Category Details</h5>
                                </div>

                                <form action="{{ route('backend.categories.update', $category['id']) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="col-md-6">
                                        <label for="inputName5" class="form-label">Category Name</label>
                                        <input type="text" class="form-control" value="{{ $category->category_name }}" placeholder="Category Name" name="category_name" required>
                                    </div>

                                    <br>
                                    <div class="col-md-6">
                                        <label for="upload" class="form-label">Category Type</label>
                                        <select class="form-select" name="category_type" aria-label="Type">
                                        <option value="" selected disabled>Select</option>
                                        <option value="book" {{ $category->category_type == 'book' ? 'selected' : '' }}>Book</option>
                                        <option value="audio" {{ $category->category_type == 'audio' ? 'selected' : '' }}>Audio</option>
                                        </select>
                                    </div>
                                    <br>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Update Category</button>
                                        <a href="{{ route('backend.categories.index') }}" class="btn btn-secondary">Back</a>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection