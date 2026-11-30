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
                                    <h5 class="card-title">Blog & News Details</h5>
                                </div>

                                    <form class="row g-3" method="post" action="{{ route('backend.news.store') }}" enctype="multipart/form-data">
                                    @csrf
                                        
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Type</div>
                                        <div class="col-lg-8 col-md-8">
                                            <select class="form-select" name="type" aria-label="Type">
                                                <option value="" selected disabled>Select</option>
                                                <option value="news">News</option>
                                                <option value="blog">Blog</option>
                                            </select>
                                        </div>
                                    </div>
                                                 
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Cover Image</div>
                                        <div class="col-lg-8 col-md-8"><input type="file" class="form-control" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImage(event, 'coverPreview')"></div>
                                        <img id="coverPreview" src="#" style="max-width: 200px; margin-top: 10px; display: none;" />
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Title</div>
                                        <div class="col-lg-8 col-md-8"><input type="text" class="form-control" name="title"></div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Contents</div>
                                        <div class="col-lg-8 col-md-8"><textarea class="form-control summernote" name="contents"></textarea></div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Add Blog / News</button>
                                        <a href="{{ route('backend.news.index') }}" class="btn btn-secondary">Back</a>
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
