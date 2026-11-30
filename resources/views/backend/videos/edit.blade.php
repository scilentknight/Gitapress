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
                                    <h5 class="card-title">Edit Video Details</h5>
                                </div>

                                <form action="{{ route('backend.video.update', $video['id']) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="col-md-6">
                                        <label for="inputName5" class="form-label">Title</label>
                                        <input type="text" class="form-control" value="{{ $video->title }}" placeholder="Video Title" name="title" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Link</b></label>
                                        <input type="text" name="link" class="form-control" value="{{ $video->link }}" placeholder="Video link" required />
                                    </div>

                                    <br>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Update Video</button>
                                        <a href="{{ route('backend.video.index') }}" class="btn btn-secondary">Back</a>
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