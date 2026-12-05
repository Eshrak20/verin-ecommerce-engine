<style>
    .ecom-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ecom-brand-text {
        color: rgb(17 24 39);
        font-size: 1.125rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .ecom-brand-logo {
        width: 2.25rem;
        height: 2.25rem;
        flex: 0 0 auto;
        border-radius: 0.7rem;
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

    .ecom-brand-login .ecom-brand-text {
        font-size: 1.25rem;
        line-height: 1.15;
    }

    .ecom-brand-login .ecom-brand-logo {
        width: 4.5rem;
        height: 4.5rem;
        border-radius: 1.2rem;
    }

    @media (max-width: 640px) {
        .fi-logo:has(.ecom-brand-login) {
            margin-bottom: 0.75rem;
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
    <img
        class="ecom-brand-logo"
        src="{{ asset('logo/veltrix-icon.svg') }}"
        alt="{{ filament()->getBrandName() }} logo"
    >
    <span class="ecom-brand-text">{{ filament()->getBrandName() }}</span>
</div>
