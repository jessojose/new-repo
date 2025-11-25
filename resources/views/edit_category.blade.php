@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'Edit Category')

<!-- Content Header -->
@section('content-header')

<!-- Content Page Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1>Edit Category</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Edit Category</li>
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
                        <h3 class="card-title">Edit Category</h3>
                    </div>

                    <form>
                        <div class="card-body">
                            <div class="row">
                                <!-- Category Title -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="categoryTitle">Category Title</label>
                                        <input type="text" name="title" class="form-control" id="categoryTitle" placeholder="Enter Category Title" required>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="categoryDescription">Description</label>
                                        <textarea name="description" class="form-control" id="exampleInputDescription" placeholder="Enter Description" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Category Image -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="categoryImage">Category Image</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input name="image" type="file" class="custom-file-input" id="categoryImage">
                                                <label class="custom-file-label" for="categoryImage">Choose file</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label><br>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="status" value="Active" class="form-check-input" id="statusActive">
                                            <label class="form-check-label" for="statusActive">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="status" value="Inactive" class="form-check-input" id="statusInactive">
                                            <label class="form-check-label" for="statusInactive">Inactive</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <input class="btn btn-success" type="submit" value="Edit Category">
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