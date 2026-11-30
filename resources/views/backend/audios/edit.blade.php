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
                                    <h5 class="card-title">Edit Audio Details</h5>
                                </div>

                                <form action="{{ route('backend.audio.update', $audio['id']) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="col-md-6">
                                        <label for="inputName5" class="form-label"><b>Title</b></label>
                                        <input type="text" class="form-control" value="{{ $audio->title }}" placeholder="Audio Title" name="title" required>
                                    </div>
    
                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Link</b></label>
                                        <input type="text" name="link" class="form-control" value="{{ $audio->link }}" placeholder="audio link" />
                                    </div>

                                    @php
                                        $ext = pathinfo($audio->file, PATHINFO_EXTENSION);
                                        $mime = match($ext) {
                                            'mp3', 'mpeg' => 'audio/mpeg',
                                            'wav' => 'audio/wav',
                                            'x-wav' => 'audio/x-wav',
                                            'ogg' => 'audio/ogg',
                                            default => 'audio/mpeg',
                                        };
                                    @endphp
                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Audio File</b></label>
                                        <audio controls style="width: 100%;" src="{{ dynamicAsset('public/storage/backend/audios/' . $audio->file) }}">
                                            Your browser does not support the audio element.
                                        </audio>
                                        <input type="file" name="file" class="form-control" placeholder="audio file" accept="audio/*" />
                                    </div>

                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Audio Type</b></label>
                                        <select class="form-select" name="audio_type" aria-label="Type">
                                        <option value="" selected disabled>Select</option>
                                            <option value="audio" {{ $audio->audio_type == 'audio' ? 'selected' : '' }}>Audio</option>
                                            <option value="prabachan" {{ $audio->audio_type == 'prabachan' ? 'selected' : '' }}>Prabachan</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Category</b></label>
                                        <select class="form-select" name="category_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ $audio->category_id == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Guru</b></label>
                                        <select class="form-select" name="guru_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($gurus as $guru)
                                            <option value="{{ $guru->id }}" {{ $audio->guru_id == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Language</b></label>
                                        <select class="form-select" name="language_id" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($languages as $language)
                                            <option value="{{ $language->id }}" {{ $language->id == $audio->language_id ? 'selected' : '' }}>{{ $language->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <br>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Update Audio</button>
                                        <a href="{{ route('backend.audio.index') }}" class="btn btn-secondary">Back</a>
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