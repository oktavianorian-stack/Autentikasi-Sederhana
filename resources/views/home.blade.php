<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | MyApp</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #4f46e5, #0ea5e9);
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        #about {
            background-color: #f8f9fa;
            padding: 80px 0;
        }

        #contact {
            background-color: #eef2ff;
            padding: 80px 0;
        }

        footer {
            background-color: #1f2937;
            color: #ccc;
            padding: 25px 0;
        }

        footer a {
            color: #93c5fd;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">MyApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>

                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link text-danger">Logout</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <h1 class="fw-bold">Selamat Datang di MyApp</h1>
            <p class="lead">Platform sederhana untuk mengelola data dan aktivitas Anda secara efisien dan aman.</p>

            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold me-2">Daftar Sekarang</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg fw-semibold">Masuk</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg fw-semibold">Buka Dashboard</a>
            @endguest
        </div>
    </section>

    <!-- Fitur -->
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Fitur Unggulan</h2>
            <p class="text-muted">Berbagai fitur terbaik yang kami sediakan untuk membantu produktivitas Anda</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card p-4 text-center">
                    <i class="bi bi-person-check fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Manajemen Akun</h5>
                    <p class="text-muted">Kelola data akun Anda dengan mudah, cepat, dan aman.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4 text-center">
                    <i class="bi bi-bar-chart-line fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Analisis Data</h5>
                    <p class="text-muted">Pantau performa dan analisis hasil aktivitas Anda secara real-time.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4 text-center">
                    <i class="bi bi-shield-lock fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Keamanan Tinggi</h5>
                    <p class="text-muted">Dilengkapi sistem enkripsi untuk melindungi data Anda dari kebocoran.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="about">
        <div class="container text-center">
            <h2 class="fw-bold text-primary mb-4">Tentang Kami</h2>
            <p class="lead mx-auto" style="max-width: 800px;">
                <strong>MyApp</strong> adalah platform digital yang dikembangkan untuk membantu pengguna
                dalam mengelola data, aktivitas, dan informasi dengan efisien.  
                Kami percaya teknologi harus membuat hidup lebih mudah — bukan rumit.  
                Dengan antarmuka sederhana dan performa cepat, MyApp dirancang untuk siapa saja.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-1">© {{ date('Y') }} <strong>MyApp</strong>. All Rights Reserved.</p>
            <p class="mb-0 small">
                Dibuat dengan ❤️ oleh Tim Pengembang  
                | <a href="#about">Tentang</a> | <a href="http://wa.me/+6281386149246">Kontak</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
