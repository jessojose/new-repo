@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'View Company')

<!-- Content Header -->
@section('content-header')

<!-- Content Page Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>View Company</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">View Company</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@endsection

<!-- Content Section -->
@section('content')
<!-- Main content -->
<div class="page-content">
    <div class="page-header">
        <div class="container-fluid">

            <div class="mb-3">
                <a class="btn btn-primary" href="{{route('add_company')}}">Add Company</a>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">

                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Logo</th>
                                        <th>Address</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Contact Person</th>
                                        <th>Edit</th>
                                        <th>View</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Company 1</td>
                                        <td><a href="{{route('edit_logo')}}"><img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" /></a></td>
                                        </td>
                                        <td>This is First Company Address</td>
                                        <td>company@gmail.com</td>
                                        <td>6766543568</td>
                                        <td style="text-align: center;"> Hr</td>
                                        <td><a class="btn btn-action" href="{{route('edit_company')}}"><i class="nav-icon fas fa-edit"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('detailed_view_company')}}"><i class="nav-icon fas fa-eye"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('delete_company')}}"><i class="nav-icon fas fa-trash"></i></a></td>
                                    </tr>

                                    <tr>
                                        <td>Company 2</td>
                                        <td><a href="edit-logo.html"><img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" /></a></td>
                                        <td>This is Secound Company Address</td>
                                        <td>company@gmail.com</td>
                                        <td>6766543568</td>
                                        <td style="text-align: center;"> Hr</td>
                                        <td><a class="btn btn-action" href="{{route('edit_company')}}"><i class="nav-icon fas fa-edit"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('detailed_view_company')}}"><i class="nav-icon fas fa-eye"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('delete_company')}}"><i class="nav-icon fas fa-trash"></i></a></td>
                                    </tr>

                                    <tr>
                                        <td>Company 3</td>
                                        <td><a href="edit-logo.html"><img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" /></a></td>
                                        <td>This is Thired Company Address</td>
                                        <td>company@gmail.com</td>
                                        <td>6766543568</td>
                                        <td style="text-align: center;"> Hr</td>
                                        <td><a class="btn btn-action" href="{{route('edit_company')}}"><i class="nav-icon fas fa-edit"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('detailed_view_company')}}"><i class="nav-icon fas fa-eye"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('delete_company')}}"><i class="nav-icon fas fa-trash"></i></a></td>
                                    </tr>

                                    <tr>
                                        <td>Company 4</td>
                                        <td><a href="edit-logo.html"><img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" /></a></td>
                                        <td>This is Fourth Company Address</td>
                                        <td>company@gmail.com</td>
                                        <td>6766543568</td>
                                        <td style="text-align: center;"> Hr</td>
                                        <td><a class="btn btn-action" href="{{route('edit_company')}}"><i class="nav-icon fas fa-edit"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('detailed_view_company')}}"><i class="nav-icon fas fa-eye"></i></a></td>
                                        <td><a class="btn btn-action" href="{{route('delete_company')}}"><i class="nav-icon fas fa-trash"></i></a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.content -->
</div>
@endsection