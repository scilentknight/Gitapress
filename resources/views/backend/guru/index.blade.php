@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>Guru</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" style="border:none" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i><span> Dashboard</span>
        </a>
      </li>
      <li class="breadcrumb-item active">Guru</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="card-title" style="display: inline-block;">Guru &nbsp;<button data-bs-toggle="modal" data-bs-target="#addguruModal" class="btn btn-primary"><span style="color:white;">Add Guru</span></button></h4>
  </div>&nbsp;

  <div class="card-body">
    <div class="table-responsive">
      
      <table class="table table-bordered" id="gurusTable" data-url="{{ route('backend.guru.index') }}" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Guru Name</th>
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

<div class="modal fade" id="addguruModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Guru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="row g-3" method="post" action="{{ route('backend.guru.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Guru Name</b></label>
            <input type="text" name="name" class="form-control" placeholder="Guru name" />
          </div>
          <br>
          <div class="col-md-12">
            <label for="upload" class="form-label"><b>Type</b></label>
            <select class="form-select" name="type" aria-label="Type">
              <option value="" selected disabled>Select</option>
              <option value="prabachan">Prabachan</option>
              <option value="writer">Writer</option>
            </select>
          </div>

        </div>
        
          </br>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Add Guru</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
