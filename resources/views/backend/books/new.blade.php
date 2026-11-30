@extends('backend.layout.master')
@section('content')
<section class="section profile">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card mb-6">
                    <div class="card-body pt-3">
                        <div class="tab-content pt-2">
                            <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <h5 class="card-title">Book Details</h5>
                                </div>

                                    <form class="row g-3" method="post" action="{{ route('backend.books.store') }}" enctype="multipart/form-data">
                                    @csrf
                                        
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Book Code</div>
                                        <div class="col-lg-8 col-md-8"><input type="text" class="form-control" name="book_code"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Book Name</div>
                                        <div class="col-lg-8 col-md-8"><input type="text" class="form-control" name="book_name"></div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Category</div>
                                        <div class="col-lg-8 col-md-8">
                                            <select class="form-select" name="category_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ $category->id == 1000 ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Guru</div>
                                        <div class="col-lg-8 col-md-8">
                                            <select class="form-select" name="guru_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($gurus as $guru)
                                                <option value="{{ $guru->id }}" {{ $guru->id == 1000 ? 'selected' : '' }}>{{ $guru->name }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Language</div>
                                        <div class="col-lg-8 col-md-8">
                                            <select class="form-select" name="language_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($languages as $language)
                                                <option value="{{ $language->id }}">{{ $language->name }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                                 
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Book Cover</div>
                                        <div class="col-lg-8 col-md-8"><input type="file" class="form-control" name="book_cover" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImage(event, 'coverPreview')"></div>
                                        <img id="coverPreview" src="#" style="max-width: 200px; margin-top: 10px; display: none;" />
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Book File</div>
                                        <div class="col-lg-8 col-md-8"><input type="file" class="form-control" name="book_file" accept="application/pdf" onchange="previewPDF(event, 'filePreview')"></div>
                                        <div id="filePreview" style="margin-top: 10px;"></div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Add Book</button>
                                        <a href="{{ route('backend.books.index') }}" class="btn btn-secondary">Back</a>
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

<script>
function previewImage(event, previewId) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById(previewId);
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}

function previewPDF(event, previewId) {
    const file = event.target.files[0];
    const output = document.getElementById(previewId);
    if (file && file.type === 'application/pdf') {
        output.innerHTML = `<embed src="${URL.createObjectURL(file)}" width="100%" height="400px" type="application/pdf">`;
    } else {
        output.innerHTML = `<p style="color: red;">Please upload a valid PDF file.</p>`;
    }
}
</script>
