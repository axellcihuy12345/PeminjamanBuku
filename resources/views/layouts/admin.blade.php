<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="mr-3 mt-2">
                    {{ Auth::user()->name }}
                </span>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>
            </li>
        </ul>

    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="#" class="brand-link text-center">
            <span class="brand-text font-weight-light">PERPUSTAKAAN</span>
        </a>

        <div class="sidebar">

            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-home"></i>
            <p>Dashboard</p>
        </a>
    </li>

    <!-- MASTER DATA DROPDOWN -->
    <li class="nav-item {{ request()->routeIs('categories.*') || request()->routeIs('books.*') ? 'menu-open' : '' }}">
        <a href="#" class="nav-link {{ request()->routeIs('categories.*') || request()->routeIs('books.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-database"></i>
            <p>
                Master Data
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>

        <ul class="nav nav-treeview">

            <!-- Kategori -->
            <li class="nav-item">
                <a href="{{ route('categories.index') }}"
                   class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Kategori</p>
                </a>
            </li>

            <!-- Buku -->
            <li class="nav-item">
                <a href="{{ route('books.index') }}"
                   class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Buku</p>
                </a>
            </li>

        </ul>
    </li>
    <!-- Data Anggota -->
<li class="nav-item">
    <a href="{{ route('members.index') }}"
       class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users"></i>
        <p>Data Anggota</p>
    </a>
</li>

<a href="{{ route('admin.laporan') }}"
   class="block px-4 py-2 rounded hover:bg-blue-100">
    Laporan
</a>
</ul>
            </nav>

        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

</div>

<!-- jQuery -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap -->
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- AdminLTE -->
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

</body>
</html>