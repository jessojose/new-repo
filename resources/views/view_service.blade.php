@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'View Service')

<!-- Content Header -->
@section('content-header')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>View Service</h1>
                </div>
                <!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">View Service</li>
                    </ol>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>

    @endsection

    <!-- Content Section -->
    @section('content')
    <!-- Main content -->
    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <div class="mb-3">
                    <a class="btn btn-primary" href="{{route('add_service')}}">Add service</a>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-tools">
                                    <div
                                        class="input-group input-group-sm"
                                        style="width: 150px">
                                        <input
                                            type="text"
                                            name="table_search"
                                            class="form-control float-right"
                                            placeholder="Search" />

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
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Image</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Title 1</td>
                                            <td>This is a First Description</td>
                                            <td>Inactive</td>
                                            <td>
                                                <img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" />
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('edit_service')}}"><i class="nav-icon fas fa-edit"></i></a>
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('delete_service')}}"><i class="nav-icon fas fa-trash"></i></a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Title 2</td>
                                            <td>This is a Secound Description</td>
                                            <td>Active</td>
                                            <td>
                                                <img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" />
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('edit_service')}}"><i class="nav-icon fas fa-edit"></i></a>
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('delete_service')}}"><i class="nav-icon fas fa-trash"></i></a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Title 3</td>
                                            <td>This is a thired Description</td>
                                            <td>Inactive</td>
                                            <td>
                                                <img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" />
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('edit_service')}}"><i class="nav-icon fas fa-edit"></i></a>
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('delete_service')}}"><i class="nav-icon fas fa-trash"></i></a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Title 4</td>
                                            <td>This is a fourth Description</td>
                                            <td>Active</td>
                                            <td>
                                                <img
                                                    src="dist/img/unaisGroupLogo.png"
                                                    alt="gallery category img"
                                                    style="width: 50px" />
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('edit_service')}}"><i class="nav-icon fas fa-edit"></i></a>
                                            </td>
                                            <td>
                                                <a class="btn btn-action" href="{{route('delete_service')}}"><i class="nav-icon fas fa-trash"></i></a>
                                            </td>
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