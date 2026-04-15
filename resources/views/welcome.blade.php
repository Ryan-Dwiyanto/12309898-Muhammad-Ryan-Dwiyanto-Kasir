<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .feature-card:hover {
        transform: translateY(-5px);
        transition: 0.3s;
    }
</style>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                🛍
            </div>
            <span class="fw-bold text-primary">IndoApril</span>
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav gap-3">
                <li class="nav-item"><a class="nav-link" href="#">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Harga</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Testimoni</a></li>
            </ul>
        </div>

        <a href="login" class="btn btn-primary rounded-pill px-4">Coba Gratis</a>
    </div>
</nav>

<!-- Hero Section -->
<section class="container py-5">
    <div class="row align-items-center">

        <!-- Left -->
        <div class="col-md-6">
            <h1 class="fw-bold display-5">
                Kelola Toko Jadi <br>
                <span class="text-primary">Lebih Mudah</span> & <br>
                Cepat
            </h1>

            <p class="text-muted mt-4">
                IndoApril adalah aplikasi kasir (POS) modern yang dirancang untuk membantu UMKM hingga bisnis besar mengelola transaksi, stok, dan laporan keuangan dalam satu platform.
            </p>

            <div class="mt-4 d-flex gap-3">
                <a href="#" class="btn btn-primary px-4 py-2">
                    Mulai Sekarang →
                </a>
                <a href="#" class="btn btn-outline-secondary px-4 py-2">
                    Lihat Demo
                </a>
            </div>

            <div class="mt-4 d-flex gap-4 text-muted small">
                <div>✔ Tanpa Kartu Kredit</div>
                <div>✔ Gratis 14 Hari</div>
            </div>
        </div>

        <!-- Right -->
        <div class="col-md-6 mt-5 mt-md-0">
            <div class="bg-white p-4 rounded-4 shadow-sm">

                <!-- Header -->
                <div class="d-flex justify-content-between mb-3">
                    <div class="bg-secondary rounded" style="height:10px;width:120px;"></div>
                    <div class="bg-primary rounded-circle" style="height:20px;width:20px;"></div>
                </div>

                <!-- Cards -->
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <div class="bg-light rounded" style="height:80px;"></div>
                    </div>
                    <div class="col-4">
                        <div class="bg-light rounded" style="height:80px;"></div>
                    </div>
                    <div class="col-4">
                        <div class="bg-light rounded" style="height:80px;"></div>
                    </div>
                </div>

                <!-- Lines -->
                <div class="mb-2 bg-light rounded" style="height:10px;"></div>
                <div class="mb-2 bg-light rounded w-75" style="height:10px;"></div>
                <div class="bg-light rounded w-50" style="height:10px;"></div>

            </div>
        </div>

    </div>
</section>

<!-- Keunggulan Section -->
<section class="py-5 bg-light">
    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">
            <small class="text-primary fw-semibold text-uppercase">
                Keunggulan Kami
            </small>
            <h2 class="fw-bold mt-2">
                Mengapa Memilih IndoApril?
            </h2>
        </div>

        <!-- Cards -->
        <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                         style="width:60px;height:60px;">
                        ⚡
                    </div>

                    <h5 class="fw-bold">Transaksi Kilat</h5>
                    <p class="text-muted mt-2">
                        Proses pembayaran kurang dari 5 detik dengan integrasi berbagai metode pembayaran digital.
                    </p>
                </div>
            </div>

            <!-- Card 2 (Highlighted) -->
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow h-100 border">
                    <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3 text-white"
                         style="width:60px;height:60px;">
                        📦
                    </div>

                    <h5 class="fw-bold">Manajemen Stok</h5>
                    <p class="text-muted mt-2">
                        Update stok otomatis secara real-time dan notifikasi saat barang mulai menipis.
                    </p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                         style="width:60px;height:60px;">
                        💰
                    </div>

                    <h5 class="fw-bold">Laporan Akurat</h5>
                    <p class="text-muted mt-2">
                        Pantau omzet harian hingga bulanan dengan grafik yang mudah dimengerti dari mana saja.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Footer -->
<footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row">

            <!-- Brand -->
            <div class="col-md-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center"
                         style="width:40px;height:40px;">
                        🛍
                    </div>
                    <h5 class="mb-0 fw-bold">IndoApril</h5>
                </div>

                <p class="text-secondary">
                    Memberdayakan jutaan pengusaha Indonesia dengan teknologi kasir yang handal dan mudah digunakan.
                </p>

                <!-- Social Icons -->
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Perusahaan -->
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Perusahaan</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Tentang Kami</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Karir</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Blog</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Kontak</a></li>
                </ul>
            </div>

            <!-- Bantuan -->
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Bantuan</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Pusat Bantuan</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Panduan Pengguna</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-2">Kebijakan Privasi</a></li>
                </ul>
            </div>

        </div>

        <!-- Bottom -->
        <div class="text-center text-secondary mt-4 pt-3 border-top">
            <small>&copy; {{ date('Y') }} IndoApril. All rights reserved.</small>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>