<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril Dashboard</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #0f172a;
            color: white;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e293b;
            color: #fff;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column p-3">

    <!-- Logo -->
    <div class="d-flex align-items-center gap-2 mb-4">
        <div class="bg-primary rounded d-flex align-items-center justify-content-center"
             style="width:40px;height:40px;">
            🛍
        </div>
        <span class="logo">IndoApril</span>
    </div>

    <!-- Menu -->
    <nav class="nav flex-column">

        <a href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="{{ route('produk.index') }}">
            <i class="bi bi-box-seam me-2"></i> Produk
        </a>

        <a href="{{ route('penjualan.index') }}">
            <i class="bi bi-receipt me-2"></i> Penjualan
        </a>

        @if (Auth::user()->role == "admin")
            <a href="{{ route('user.index') }}">
                <i class="bi bi-people me-2"></i> User
            </a>
        @endif

    </nav>

</div>

<!-- Content -->
<div class="content">

    <!-- Topbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">@yield('title')</h4>
        <div class="d-flex align-items-center gap-3">
            <span>Halo, {{ Auth::user()->role }}</span>
            <form action="{{ route('logout') }}" method="post" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>
    @yield('content')

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>