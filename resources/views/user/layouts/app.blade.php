<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - SIDUMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('asset/logo.png') }}">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    
    {{-- CSS App (jika ada) --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background-color: #f8f9fa;
        }

        header {
            background-color: #253B80;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header .logo-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }

        header .logo-link img {
            height: 30px;
            margin-right: 10px;
        }

        header .faq-button {
            background-color: transparent;
            border: 2px solid white;
            border-radius: 30px;
            color: white;
            padding: 5px 15px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        header .faq-button:hover {
            background-color: white;
            color: #253B80;
        }

        main {
            flex: 1;
            padding: 40px 20px;
            background-color: white;
        }

        footer {
            background-color: #253B80;
            color: white;
            text-align: center;
            padding: 15px 0;
        }

        footer a {
            color: #ffc107;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .btn-custom-send {
            background-color: #253B80;
            color: white;
            border: none;
            padding: 10px 25px;
            font-weight: bold;
            border-radius: 30px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .btn-custom-send:hover {
            background-color: #1b2e66;
            color: #ffc107;
        }

        .btn-custom-send i {
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    {{-- Custom Header --}}
    <header>
        <a href="{{ route('user.home') }}" class="logo-link">
            <img src="{{ asset('asset/logo.png') }}" alt="Logo SIDUMA">
            SIDUMA
        </a>
        <a href="#" class="faq-button">FAQ ?</a>
    </header>

    {{-- Main Content --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer>
        <div class="container">
            <small>&copy; {{ date('Y') }} SIDUMA - Sistem Aduan Mahasiswa. All rights reserved.</small>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
