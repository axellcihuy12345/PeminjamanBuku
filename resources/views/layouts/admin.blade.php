<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Fonts (Modern & Clean) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Navbar */
        .main-header {
            background-color: #fff;
            border-bottom: 1px solid #e4e7eb;
        }
        .main-header .nav-link {
            color: #333;
        }
        .main-header .btn-danger {
            background-color: #ef4444;
            border: none;
            font-weight: 600;
        }
        .main-header .btn-danger:hover {
            background-color: #dc2626;
        }

        /* Sidebar */
        .main-sidebar {
            background-color: #1f2937;
        }
        .main-sidebar .nav-link {
            color: #d1d5db;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
        }
        .main-sidebar .nav-link.active {
            background-color: #3b82f6;
            color: #fff;
            font-weight: 600;
        }
        .main-sidebar .nav-link:hover {
            background-color: #2563eb;
            color: #fff;
        }

        .brand-link {
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: 1px;
        }

        /* Laporan button */
        .sidebar a.block {
            display: block;
            margin: 0.5rem 1rem;
            padding: 0.5rem 1rem;
            background-color: #3b82f6;
            color: #fff;
            border-radius: 0.5rem;
            font-weight: 600;
            text-align: center;
            transition: background-color 0.2s;
        }
        .sidebar a.block:hover {
            background-color: #2563eb;
            text-decoration: none;
        }

        /* Content */
        .content-wrapper {
            background-color: #f9fafb;
        }
        .content {
            padding-top: 2rem;
        }

        /* Card & Box shadow */
        .card, .small-box {
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item">
                <span class="mr-3 font-semibold text-gray-700">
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
            <span class="brand-text font-weight-bold">PERPUSTAKAAN</span>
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

                    <!-- Kategori -->
<li class="nav-item">
    <a href="{{ route('categories.index') }}"
       class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tags"></i>
        <p>Kategori</p>
    </a>
</li>

<!-- Buku -->
<li class="nav-item">
    <a href="{{ route('books.index') }}"
       class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-book"></i>
        <p>Buku</p>
    </a>
</li>

                    <!-- Data Anggota -->
                    <li class="nav-item">
                        <a href="{{ route('members.index') }}"
                           class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Anggota</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.laporan') }}"
                            class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Laporan</p>
                        </a>
                    </li>

                    

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <section class="content">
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