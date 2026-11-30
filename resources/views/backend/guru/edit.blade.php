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
                                    <h5 class="card-title">Edit Guru Details</h5>
                                </div>

                                <form action="{{ route('backend.guru.update', $guru['id']) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="col-md-6">
                                        <label for="inputName5" class="form-label">Guru Name</label>
                                        <input type="text" class="form-control" value="{{ $guru->name }}" placeholder="Guru Name" name="name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="upload" class="form-label"><b>Type</b></label>
                                        <select class="form-select" name="type" aria-label="Type">
                                            <option value="" selected disabled>Select</option>
                                            <option value="prabachan" {{ $guru->type == 'prabachan' ? 'selected' : '' }}>Prabachan</option>
                                            <option value="writer" {{ $guru->type == 'writer' ? 'selected' : '' }}>Writer</option>
                                        </select>
                                    </div>
                                    <br>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Update Guru</button>
                                        <a href="{{ route('backend.guru.index') }}" class="btn btn-secondary">Back</a>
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