@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>Categories</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" style="border:none" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i><span> Dashboard</span>
        </a>
      </li>
      <li class="breadcrumb-item active">Categories</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="card-title" style="display: inline-block;">Categories &nbsp;<button data-bs-toggle="modal" data-bs-target="#addcategoryModal" class="btn btn-primary"><span style="color:white;">Add Category</span></button></h4>
  </div>&nbsp;

  <div class="card-body">
    <div class="table-responsive">

      <table class="table table-bordered" id="categoriesTable" data-url="{{ route('backend.categories.index') }}" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Category Name</th>
            <th>Type</th>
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

<div class="modal fade" id="addcategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="row g-3" method="post" action="{{ route('backend.categories.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Category Name</b></label>
            <input type="text" name="category_name" class="form-control" placeholder="category name" />
          </div>
          </br>

          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Category Type</b></label>
            <select class="form-select" name="category_type" aria-label="Type">
              <option value="" selected disabled>Select</option>
              <option value="book" selected>Book</option>
              <option value="audio">Audio</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Add Category</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection