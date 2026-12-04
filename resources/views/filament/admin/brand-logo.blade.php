<style>
    .ecom-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ecom-brand img {
        display: block;
        height: 2rem;
        width: auto;
    }

    .ecom-brand .ecom-brand-dark {
        display: none;
    }

    .dark .ecom-brand .ecom-brand-light {
        display: none;
    }

    .dark .ecom-brand .ecom-brand-dark {
        display: block;
    }

    .ecom-brand-text {
        color: rgb(17 24 39);
        font-size: 1.125rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .dark .ecom-brand-text {
        color: rgb(255 255 255);
    }

    .fi-logo:has(.ecom-brand-login) {
        height: auto !important;
        margin-bottom: 0.875rem;
        overflow: visible;
    }

    .ecom-brand-login {
        display: inline-flex;
        flex-direction: column;
        justify-content: center;
        gap: 0.625rem;
        max-width: min(100%, 24rem);
        text-align: center;
    }

    .ecom-brand-login img {
        height: clamp(3.75rem, 8vw, 4.5rem);
        max-width: 100%;
        object-fit: contain;
    }

    .ecom-brand-login .ecom-brand-text {
        font-size: 1.25rem;
        line-height: 1.15;
    }

    @media (max-width: 640px) {
        .fi-logo:has(.ecom-brand-login) {
            margin-bottom: 0.75rem;
        }

        .ecom-brand-login img {
            height: 3.25rem;
        }

        .ecom-brand-login .ecom-brand-text {
            font-size: 1.125rem;
        }
    }
</style>

@php
    $isAdminLogin = request()->is('admin/login');
@endphp

<div @class(['ecom-brand', 'ecom-brand-login' => $isAdminLogin])>
    <img src="{{ asset('logo/Logo_Light_Theme.png') }}" alt="{{ config('app.name') }}" class="ecom-brand-light">
    <img src="{{ asset('logo/Logo_Dark_Theme.png') }}" alt="{{ config('app.name') }}" class="ecom-brand-dark">
    <span class="ecom-brand-text">Ecommerce Engine</span>
</div>