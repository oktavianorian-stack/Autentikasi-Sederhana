<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* 🌊 Warna latar belakang dinamis */
        body.login-page {
            background: linear-gradient(135deg, #007bff, #00b4d8);
        }
        body.register-page {
            background: linear-gradient(135deg, #28a745, #6fdc8c);
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body class="font-sans text-gray-900 antialiased 
    {{ request()->is('login') ? 'login-page' : (request()->is('register') ? 'register-page' : 'bg-light') }}">
    
    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center py-5">

        <div class="mb-4 text-center">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-primary" />
            </a>
        </div>

        <div class="w-100" style="max-width: 420px;">
            <div class="card auth-card p-4">
                {{ $slot }}
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
