@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'Detailed Company View')

<!-- Content Header -->
@section('content-header')

<!-- Content Page Header -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
      <h1>Detailed Company View</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Detailed Company View</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>

@endsection

<!-- Content Section -->
@section('content')
<!-- Main content -->
<div class="card card-solid">
  <div class="card-body pb-0">
    <div class="row">
      <div
        class="col-12 col-sm-12 col-md-2 d-flex align-items-stretch flex-column"></div>

      <div
        class="col-12 col-sm-12 col-md-8 d-flex align-items-stretch flex-column">
        <div class="card bg-light d-flex flex-fill">
          <div class="card-header text-muted border-bottom-0">
            <h3 style="text-align: center">
              Detailed View of
              <span style="color: #4caf50">Company Name</span>
            </h3>
          </div>
          <div class="card-body pt-2">
            <div class="row">
              <div class="col-12 text-center">
                <img
                  src="dist/img/unaisGroupLogo.png"
                  alt="gallery category img"
                  style="width: 30%"
                  alt="logo"
                  class="img-circle img-fluid" />
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <p class="lead"><b>Name: </b>Company Name</p>
                <p class="lead"><b>Address: </b>This is a Company Address</p>
                <p style="white-space: nowrap" class="lead">
                  <b>E-mail: </b>company@gmail.com
                </p>
                <p class="lead"><b>Phone: </b>7024353674</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div
        class="col-12 col-sm-12 col-md-2 d-flex align-items-stretch flex-column"></div>
    </div>
  </div>
  <!-- /.card-body -->
</div>
<!-- /.content -->
</div>
@endsection