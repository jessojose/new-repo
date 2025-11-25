@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'Edit Blog')

<!-- Content Header -->
@section('content-header')

<!-- Content Page Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1>Edit Blog</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Edit Blog</li>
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
            <!-- left column -->
            <div class="col-md-8">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Blog</h3>
                    </div>

                    <form>
                        <div class="card-body">
                            <div class="row">
                                <!-- Title Field -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputTitle">Title</label>
                                        <input type="text" name="title" class="form-control" id="exampleInputTitle" placeholder="Enter Blog Title" required>
                                    </div>
                                </div>

                                <!-- Description Field -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputDescription">Description</label>
                                        <textarea type="text" name="description" class="form-control" id="exampleInputDescription" placeholder="Enter Description" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Date Field -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputDate">Date</label>
                                        <input type="date" name="date" class="form-control" id="exampleInputDate" placeholder="Select date" required>
                                    </div>
                                </div>

                                <!-- Time Field -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputTime">Time</label>
                                        <input type="time" name="time" class="form-control" id="exampleInputTime" placeholder="Select Time" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputFile">Image</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input name="image" type="file" class="custom-file-input" id="exampleInputFile">
                                                <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <input class="btn btn-success" type="submit" value="Edit Blog">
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