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
                                    <h5 class="card-title">Magazine Details</h5>
                                </div>

                                <form action="{{ route('backend.magazines.uploadFiles', $magazine['id']) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Year</div>
                                        <div class="col-lg-8 col-md-8">
                                            <select class="form-select" name="year_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year->id }}" {{ $magazine->year_id == $year->id ? 'selected' : '' }}>{{ $year->year }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Month</div>
                                        <div class="col-lg-8 col-md-8">
                                            <select class="form-select" name="month_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($months as $month)
                                                <option value="{{ $month->id }}" {{ $magazine->month_id == $month->id ? 'selected' : '' }}>{{ $month->month_name }}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Magazine Cover</div>
                                        <div class="col-lg-8 col-md-8"><input type="file" class="form-control" name="cover_page" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImage(event, 'coverPreview')"></div>
                                        <img id="coverPreview" src="{{ isset($magazine->cover_page) ? $magazine['image_full_url'] : '#' }}" style="max-width: 200px; margin-top: 10px; {{ isset($magazine->cover_page) ? '' : 'display: none;' }}" />
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 label">Magazine File</div>
                                        <div class="col-lg-8 col-md-8"><input type="file" class="form-control" name="file" accept="application/pdf" onchange="previewPDF(event, 'filePreview')"></div>
                                        <div id="filePreview" style="margin-top: 10px;">    
                                            @if (!empty($magazine->file))
                                                <embed 
                                                    src="{{ $magazine['file_full_url'] }}" 
                                                    width="100%" 
                                                    height="400px" 
                                                    type="application/pdf"
                                                >
                                            @endif
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Update Magazine</button>
                                        <a href="{{ route('backend.magazines.index') }}" class="btn btn-secondary">Back</a>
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