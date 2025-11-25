@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'Edit Logo')

<!-- Content Header -->
@section('content-header')

<!-- Content Page Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1>Edit Logo</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Edit Logo</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>

@endsection

<!-- Content Section -->
@section('content')
<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Image</h3>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <!-- Company Name -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="companyLogo">View Image</label>
                                            <div class="input-group">
                                                <img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="Gallery category img"
                                                    style="width: 100px; height: auto;" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Logo -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="companyLogo">New Image</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="logo" type="file" class="custom-file-input" id="companyLogo">
                                                    <label class="custom-file-label" for="companyLogo">Choose file</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <input class="btn btn-success" type="submit" value="Edit Image">
                        </div>
                    </form>

                </div>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
</section>
<!-- /.content -->
</div>
@endsection