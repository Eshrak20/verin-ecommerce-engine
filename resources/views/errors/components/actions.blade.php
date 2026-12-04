<div class="error-actions">
    <button
        type="button"
        class="error-action error-action-primary"
        onclick="goBack()"
    >
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        <span>Go Back</span>
    </button>

    <a href="{{ url('/') }}" class="error-action error-action-secondary">
        <i class="fa-solid fa-house" aria-hidden="true"></i>
        <span>Back to Homepage</span>
    </a>

    <a
        href="https://ilabs360.com"
        class="error-action error-action-secondary"
        target="_blank"
        rel="noopener noreferrer"
    >
        <i class="fa-solid fa-globe" aria-hidden="true"></i>
        <span>Visit Our Website</span>
    </a>
</div>

<script>
    function goBack() {
        const fallbackUrl = @json(url('/'));
        const referrer = document.referrer;

        // Only return to a previous page on the same origin.
        if (referrer && new URL(referrer).origin === window.location.origin) {
            window.location.href = referrer;
            return;
        }

        // Fall back to the homepage if there is no same-origin referrer.
        if (window.history.length > 1) {
            window.history.back();
            return;
        }

        window.location.href = fallbackUrl;
    }
</script>