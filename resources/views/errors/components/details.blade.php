@php
    $errorDetails = [
        401 => 'Your session may have expired. Please sign in to continue.',
        403 => 'You do not have permission to access this resource.',
        404 => 'The requested page could not be found.',
        419 => 'Your session has expired. Please refresh and try again.',
        429 => 'Too many requests. Please wait before trying again.',
        500 => 'An unexpected server error occurred.',
        503 => 'The service is temporarily unavailable.',
    ];

    $currentCode = (int) ($code ?? 500);
@endphp

<div class="error-details">
    <div class="error-details-content">
        <span class="error-details-label">Error reference</span>
        <code class="error-details-exception">
            HTTP {{ $currentCode }}
        </code>

        <p class="error-details-message">
            {{ $errorDetails[$currentCode] ?? 'Please try again later.' }}
        </p>
    </div>
</div>