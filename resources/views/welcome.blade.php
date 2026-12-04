<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#030806">

    <title>Ecommerce Engine iLabs360</title>

    <link rel="preload" as="image" type="image/webp" href="{{ asset('logo/logo-dark-theme.webp') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|jetbrains-mono:500" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body class="is-loading">

    <div class="bg" aria-hidden="true">
        <div class="orb orb--1"></div>
        <div class="orb orb--2"></div>
        <div class="orb orb--3"></div>
        <div class="bg__grid"></div>
        <div class="bg__noise"></div>
        <div class="bg__vignette"></div>
    </div>

    <!-- Loader -->
    <div class="loader" id="loader" role="progressbar" aria-label="Loading" aria-valuemin="0" aria-valuemax="100"
        aria-valuenow="0">
        <div class="loader__inner">
            <div class="ring">
                <svg viewBox="0 0 184 184" aria-hidden="true">
                    <defs>
                        <linearGradient id="ringGradient" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#3dfc8f" />
                            <stop offset="70%" stop-color="#7dffb3" />
                            <stop offset="100%" stop-color="#b6ffd6" />
                        </linearGradient>
                    </defs>

                    <circle class="ring__track" cx="92" cy="92" r="86" />
                    <circle class="ring__bar" id="ringBar" cx="92" cy="92" r="86" />
                </svg>

                <div class="ring__glass">
                    <span class="ring__value">
                        <span id="percent">0</span>
                        <small>%</small>
                    </span>
                </div>
            </div>

            <div class="loader__label">
                <span class="loader__text" id="loaderText">
                    Initializing engine
                </span>

                <div class="loader__bar">
                    <span id="loaderBar"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Page -->
    <div class="page">

        <header class="topbar">
            <span class="pill reveal" style="--i:0">
                <span class="dot"></span>
                All systems operational
            </span>

            <span class="pill pill--hide-sm reveal" style="--i:1">
                {{ ucfirst(app()->environment()) }} environment
            </span>
        </header>

        <main class="hero">
            <section class="card reveal" style="--i:0">

                <picture class="logo reveal" style="--i:1">
                    <source srcset="{{ asset('logo/logo-dark-theme.webp') }}" type="image/webp">

                    <img src="{{ asset('logo/logo-dark-theme.png') }}" alt="iLabs360" width="1200" height="272">
                </picture>

                <p class="eyebrow reveal" style="--i:2">
                    Ecommerce Engine
                </p>

                <h1 class="title reveal" style="--i:3">
                    Welcome to <span class="glow">iLabs360</span><br>
                    Ecommerce Engine Platform
                </h1>

                <p class="subtitle reveal" style="--i:4">
                    The backend that powers the storefront API and the admin panel
                    for managing products, orders and customers.
                </p>

                <div class="divider reveal" style="--i:5"></div>

                <div class="stats reveal" style="--i:6">
                    <div class="stat">
                        <span class="stat__label">REST API</span>
                        <span class="stat__value">/api/v1</span>
                    </div>

                    <div class="stat">
                        <span class="stat__label">Admin Panel</span>
                        <span class="stat__value">/admin</span>
                    </div>

                    <div class="stat">
                        <span class="stat__label">Laravel</span>
                        <span class="stat__value">v{{ app()->version() }}</span>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="quick-links reveal" style="--i:7">
                    <a href="{{ url('/admin') }}" class="quick-link" target="_blank" rel="noopener noreferrer">
                        Admin Panel
                    </a>

                    <a href="{{ url('/api/documentation') }}" class="quick-link" target="_blank"
                        rel="noopener noreferrer">
                        API Documentation
                    </a>

                    @if (app()->environment('local'))
                        <form action="{{ route('swagger.generate') }}" method="POST" class="quick-link-form">
                            @csrf

                            <button type="submit" class="quick-link">
                                Generate Swagger
                            </button>
                        </form>
                    @endif
                </div>

                @if (session('swagger_status'))
                    <p class="swagger-message swagger-message--success" role="status">
                        {{ session('swagger_status') }}
                    </p>
                @endif

                @if (session('swagger_error'))
                    <p class="swagger-message swagger-message--error" role="alert">
                        {{ session('swagger_error') }}
                    </p>
                @endif

            </section>
        </main>

        <footer class="footer reveal" style="--i:8">
            <span>
                &copy; {{ date('Y') }}
                <strong>iLabs360</strong>.
                All rights reserved.
            </span>

            <span>
                PHP {{ PHP_VERSION }}
            </span>

            <span>
                This product is created by
                <a href="https://ilabs360.com/" target="_blank" rel="noopener noreferrer">
                    <strong>iLabs360 Team</strong>
                </a>
            </span>
        </footer>

    </div>

    <script src="{{ asset('js/home.js') }}"></script>
</body>

</html>
