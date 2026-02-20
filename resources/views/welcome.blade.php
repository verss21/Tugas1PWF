<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                *, *::before, *::after { box-sizing: border-box; }
                body {
                    font-family: 'Instrument Sans', sans-serif;
                    margin: 0;
                    min-height: 100vh;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    background: #f9f9f9;
                    color: #1a1a1a;
                }
                .navbar {
                    position: fixed;
                    top: 0;
                    right: 0;
                    padding: 16px 24px;
                    display: flex;
                    gap: 12px;
                }
                .navbar a {
                    text-decoration: none;
                    color: #333;
                    font-size: 14px;
                    padding: 6px 14px;
                    border-radius: 6px;
                    border: 1px solid #ddd;
                    transition: background 0.2s;
                }
                .navbar a:hover { background: #eee; }
                .card {
                    background: #ffffff;
                    border-radius: 16px;
                    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
                    padding: 50px 60px;
                    text-align: center;
                    max-width: 480px;
                    width: 90%;
                }
                .card .label {
                    font-size: 13px;
                    text-transform: uppercase;
                    letter-spacing: 2px;
                    color: #f05340;
                    margin-bottom: 10px;
                    font-weight: 600;
                }
                .card h1 {
                    font-size: 32px;
                    font-weight: 700;
                    margin: 0 0 30px 0;
                    color: #1a1a1a;
                }
                .card .info-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 14px 0;
                    border-bottom: 1px solid #f0f0f0;
                    font-size: 16px;
                }
                .card .info-row:last-child { border-bottom: none; }
                .card .info-row .key {
                    color: #888;
                    font-weight: 500;
                }
                .card .info-row .value {
                    color: #1a1a1a;
                    font-weight: 600;
                }
                .footer {
                    margin-top: 30px;
                    font-size: 12px;
                    color: #aaa;
                }

                @media (prefers-color-scheme: dark) {
                    body { background: #1a1a1a; color: #f5f5f5; }
                    .card { background: #2a2a2a; box-shadow: 0 8px 30px rgba(0,0,0,0.4); }
                    .card h1 { color: #f5f5f5; }
                    .card .info-row { border-bottom-color: #3a3a3a; }
                    .card .info-row .value { color: #f5f5f5; }
                    .navbar a { color: #ccc; border-color: #444; }
                    .navbar a:hover { background: #333; }
                }
            </style>
        @endif
    </head>
    <body>

        <!-- Navbar Login/Register -->
        @if (Route::has('login'))
            <nav class="navbar">
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </nav>
        @endif

        <!-- Card Utama -->
        <div class="card">
            <div class="info-row">
                <span class="key">Nama</span>
                <span class="value">Raehan Arjun</span>
            </div>
            <div class="info-row">
                <span class="key">NIM</span>
                <span class="value">20230140120</span>
        </div>

        <p class="footer">Laravel v{{ Illuminate\Foundation\Application::VERSION }} · PHP v{{ PHP_VERSION }}</p>

    </body>
</html>