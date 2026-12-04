<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#030806">

    <title>{{ $title ?? 'Something went wrong' }} | Innovation Lab 360</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <link rel="stylesheet" href="{{ asset('css/errors/error.css') }}">
    <link rel="stylesheet" href="{{ asset('css/errors/icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/errors/actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/errors/details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/errors/brand.css') }}">
</head>

<body>
    <div class="error-page">
        <div class="error-background-glow error-background-glow-one"></div>
        <div class="error-background-glow error-background-glow-two"></div>

        {{-- Main two-column error card --}}
        <div class="error-layout">

            {{-- Left panel --}}
            <main class="error-main-panel">
                <a
                    href="https://ilabs360.com"
                    class="error-eyebrow"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <span class="error-eyebrow-dot"></span>
                    Innovation Lab 360
                    <i class="fa-solid fa-arrow-up-right-from-square"
                       aria-hidden="true"></i>
                </a>

                {{-- Lottie animation --}}
                <div
                    id="error-animation"
                    class="error-animation"
                    role="img"
                    aria-label="Error animation"
                ></div>

                <div class="error-code-row">
                    <span class="error-code-label">ERROR</span>
                    <span class="error-code-divider"></span>
                    <span class="error-code-number">
                        {{ $errorCode ?? 500 }}
                    </span>
                </div>

                <h1 class="error-title">
                    {{ $title ?? 'Something went wrong' }}
                </h1>

                <p class="error-message">
                    {{ $message ?? 'An unexpected error occurred. Please try again.' }}
                </p>

                <p class="error-reference">
                    Reference: HTTP {{ $errorCode ?? 500 }}
                </p>
            </main>

            {{-- Right panel --}}
            <aside class="error-side-panel">
                <div class="error-side-content">
                    <div class="error-side-icon">
                        <i class="fa-solid fa-compass" aria-hidden="true"></i>
                    </div>

                    <h2 class="error-side-heading">
                        Let’s get you back
                    </h2>

                    <p class="error-side-description">
                        Don't worry. You can return to the homepage
                        or explore our Admin Panel while we get things back on track.
                    </p>

                    @include('errors.components.actions')

                    @include('errors.components.details', [
                        'code' => $errorCode ?? 500,
                        'exception' => $exception ?? null,
                    ])
                </div>

                <div class="error-side-bottom">
                    <p class="error-support-note">
                        <i class="fa-regular fa-circle-question"
                           aria-hidden="true"></i>
                        Need help? Visit our website for assistance.
                    </p>

                    @include('errors.components.brand')
                </div>
            </aside>
        </div>

        {{-- Debug details: outside the entire two-column card --}}
        @include('errors.components.debug-details', [
            'exception' => $exception ?? null,
        ])
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('error-animation');

            if (container && window.lottie) {
                window.lottie.loadAnimation({
                    container: container,
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: @json(asset('animations/error.json')),
                });
            }
        });
    </script>
</body>
</html>