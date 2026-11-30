@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>Videos</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" style="border:none" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i><span> Dashboard</span>
        </a>
      </li>
      <li class="breadcrumb-item active">Videos</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="card-title" style="display: inline-block;">Videos &nbsp;<button data-bs-toggle="modal" data-bs-target="#addvideoModal" class="btn btn-primary"><span style="color:white;">Add Video</span></button></h4>
  </div>&nbsp;

  <div class="card-body">
    <div class="table-responsive">
      
      <table class="table table-bordered" id="videosTable" data-url="{{ route('backend.video.index') }}" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Title</th>
            <th>Link</th>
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

<div class="modal fade" id="addvideoModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Video</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="row g-3" method="post" action="{{ route('backend.video.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Title</b></label>
            <input type="text" name="title" class="form-control" placeholder="Video title" required />
          </div>
          <br>
          
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Link</b></label>
            <input type="text" name="link" class="form-control" placeholder="Video link" required />
          </div>
        </div>
        
          </br>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Add Video</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
