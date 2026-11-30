@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>Audios</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" style="border:none" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i><span> Dashboard</span>
        </a>
      </li>
      <li class="breadcrumb-item active">Audios</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="card-title" style="display: inline-block;">Audios &nbsp;<button data-bs-toggle="modal" data-bs-target="#addaudioModal" class="btn btn-primary"><span style="color:white;">Add Audio</span></button></h4>
  </div>&nbsp;

  <div class="card-body">
    <div class="table-responsive">
      
      <table class="table table-bordered" id="audiosTable" data-url="{{ route('backend.audio.index') }}" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Title</th>
            <th>Link</th>
            <th>Guru</th>
            <th>Category</th>
            <th>Publish</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>

    </div>
  </div>
</div>

<div class="modal fade" id="addaudioModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Audio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="row g-3" method="post" action="{{ route('backend.audio.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Title</b></label>
            <input type="text" name="title" class="form-control" placeholder="audio title" required />
          </div>
          <br>
          
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Link</b></label>
            <input type="text" name="link" class="form-control" placeholder="audio link" />
          </div>
          <br>
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Audio File</b></label>
            <input type="file" name="file" class="form-control" placeholder="audio file" accept="audio/*"  />
          </div>
          <br>
          
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Audio Type</b></label>
            <select class="form-select" name="audio_type" aria-label="Type">
              <option value="" selected disabled>Select</option>
                <option value="audio" selected>Audio</option>
                <option value="prabachan">Prabachan</option>
            </select>
          </div>
          <br>
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Category</b></label>
            <select class="form-select" name="category_id" aria-label="Type">
              <option value="" selected disabled>Select</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ $category->id == 1000 ? 'selected' : '' }}>{{ $category->category_name }}</option>
              @endforeach
            </select>
          </div>
          <br>
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Guru</b></label>
            <select class="form-select" name="guru_id" aria-label="Type">
              <option value="" selected disabled>Select</option>
              @foreach ($gurus as $guru)
                <option value="{{ $guru->id }}" {{ $guru->id == 1000 ? 'selected' : '' }}>{{ $guru->name }}</option>
              @endforeach
            </select>
          </div>
          <br>
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Language</b></label>
            <select class="form-select" name="language_id" aria-label="Type">
              <option value="" selected disabled>Select</option>
              @foreach ($languages as $language)
                <option value="{{ $language->id }}">{{ $language->name }}</option>
              @endforeach
            </select>
          </div>

        </div>
        
          </br>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Add Audio</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
