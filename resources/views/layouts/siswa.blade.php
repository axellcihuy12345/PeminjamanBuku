<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Perpustakaan</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>



<body>

<div class="d-flex">

    <div class="bg-dark text-white p-3" style="width: 250px; min-height:100vh;">

    <h4 class="mb-4">📚 Perpustakaan</h4>

    <a href="{{ route('member.dashboard') }}"
       class="d-block text-white text-decoration-none p-2 rounded mb-2">
        🏠 Dashboard
    </a>

    <a href="{{ route('siswa.buku') }}"
       class="d-block text-white text-decoration-none p-2 rounded mb-2">
        📖 Daftar Buku
    </a>

    <a href="{{ route('loans.index') }}"
       class="d-block text-white text-decoration-none p-2 rounded mb-2">
        📚 Buku Saya
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">
    @csrf
    <button class="btn btn-danger w-100">
        Logout
    </button>
</form>

</div>

    <!-- MAIN -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        <div class="bg-light p-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0">@yield('title')</h5>

            <div class="text-end">
                <strong>{{ auth()->user()->username }}</strong><br>
                <small>{{ auth()->user()->nama }}</small>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>

    </div>

</div>

</body>
</html>