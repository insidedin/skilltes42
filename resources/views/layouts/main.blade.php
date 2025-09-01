<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
        font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            background-color: rgb(228, 192, 192);
            min-height: 100vh;
            min-width: 35vh;
            color: #737373;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar .nav-link {
            color: #444242;
            transition: background-color 0.3s ease;
        }

        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background-color: #323232;
            color: #f2f2f2;
        }

        .profile-info img {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
        }
        hr {
            height: 4px;
            background-color: #ffffff;
            margin: 10px 0;
        }
    </style>
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<main class="d-flex">
        <div class="sidebar d-flex flex-column flex-shrink-0 p-3">
            <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                <span class="fs-4">Digital Stock</span>
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <!-- Menambahkan class active jika route cocok -->
                <li>
                    <a href="/dashboard" class="px-1 side nav-item nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-fill mx-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="/user" class="px-1 side nav-item nav-link {{ Request::is('user') ? 'active' : '' }}">
                        <i class="bi bi-person-fill mx-2"></i>Data User
                    </a>
                </li>
                <div class="px-3 text-decoration-none"><strong>Data Penjualn</strong></div>
                <li>
                    <a href="/barang" class="px-4 side nav-item nav-link {{ Request::is('barang') ? 'active' : '' }}">
                        <i class="bi bi-file-bar-graph mx-2"></i>Barang
                    </a>
                </li>
                <li>
                    <a href="/penjualan" class="px-4 side nav-item nav-link {{ Request::is('penjualan') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right mx-2"></i>Penjualan
                    </a>
                </li>
            </ul>
            <hr>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle profile-info"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <!-- Tampilkan avatar admin yang login -->
                    <img src="{{ asset('assets/images/swag.jpeg') }}" alt="" width="32" height="32"
                        class="rounded-circle me-2">
                    <strong></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                       
                    </li>
                </ul>
            </div>
        </div>

        <main class="p-4 container">
            @yield('konten')
        </main>
    </main>
</body>
</html>