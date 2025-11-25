<!DOCTYPE html>
<html lang="en">

<head>
    <title>Unais Group| @yield('title')</title>
    @yield('link')
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <!--  Wrapper Start -->
    <div class="wrapper">

        @section('Preloader')
        <!-- Preloader -->
        <!-- <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="/dist/img/unaisGroupLogo.png" alt="unaisGroupLogo" height="100" width="100">
        </div> -->
        @endsection

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="/" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{route('view_contact')}}" class="nav-link">Contact</a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <span class="brand-link">
                <img src="/dist/img/unaisGroupLogo.png" alt="UnaisGroup Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">Unais Group</span>
            </span>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-item menu-open">
                            <a href="{{route('index')}}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>
                                    Home
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_category')}}" class="nav-link {{ Request::is('view_category') ? 'active' : '' }}">
                                <i class="nav-icon far fa-copy"></i>
                                <p>
                                    View Category
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_gallery')}}" class="nav-link {{ Request::is('view_gallery') ? 'active' : '' }}">
                                <i class="nav-icon far fa-image"></i>
                                <p>
                                    View Gallery
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_service')}}" class="nav-link {{ Request::is('view_service') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>
                                    Service
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_blog')}}" class="nav-link {{ Request::is('view_blog') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>
                                    Blog
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_event')}}" class="nav-link {{ Request::is('view_event') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar"></i>
                                <p>
                                    Event
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_company')}}" class="nav-link {{ Request::is('view_company') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-columns"></i>
                                <p>
                                    Company Details
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('view_contact')}}" class="nav-link {{ Request::is('view_contact') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-envelope"></i>
                                <p>
                                    Contact
                                </p>
                            </a>
                        </li>

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">

            <!-- Content Header -->
            @yield('content-header')
            <!-- Content Header End -->

            <!-- Main Content -->
            @yield('content')
            <!-- Main Content End -->

        </div>
        <!-- Content Wrapper End -->

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Copyright &copy; 2024 <a href="https://www.instagram.com/unaisgroup/" target="_blank">unaisGroup</a>.</strong>
            All rights reserved.
            <!-- <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 3.2.0
            </div> -->
        </footer>
        <!-- Footer End-->
    </div>
    <!--  Wrapper End -->
</body>
</html>