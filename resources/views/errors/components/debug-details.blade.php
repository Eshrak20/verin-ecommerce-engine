@php
    $showDebugDetails = config('app.debug')
        && isset($exception)
        && $exception instanceof \Throwable;
@endphp

@if ($showDebugDetails)
    <section class="error-debug" aria-label="Exception debugging details">
        <button
            type="button"
            class="error-debug-toggle"
            aria-expanded="false"
            aria-controls="error-debug-panel"
        >
            <span class="error-debug-toggle-label">
                <i class="fa-solid fa-bug" aria-hidden="true"></i>
                <span class="error-debug-toggle-text">Show details</span>
            </span>

            <i
                class="fa-solid fa-chevron-down error-debug-chevron"
                aria-hidden="true"
            ></i>
        </button>

        <div id="error-debug-panel" class="error-debug-panel" hidden>
            <div class="error-debug-heading">
                <span class="error-debug-status">EXCEPTION DETAILS</span>
                <span class="error-debug-badge">DEBUG MODE</span>
            </div>

            <div class="error-debug-item">
                <span class="error-debug-label">Exception</span>
                <code class="error-debug-value">{{ get_class($exception) }}</code>
            </div>

            <div class="error-debug-item">
                <span class="error-debug-label">Message</span>
                <pre class="error-debug-pre">{{ $exception->getMessage() }}</pre>
            </div>

            <div class="error-debug-item">
                <span class="error-debug-label">File</span>
                <code class="error-debug-value">{{ $exception->getFile() }}</code>
            </div>

            <div class="error-debug-item">
                <span class="error-debug-label">Line</span>
                <code class="error-debug-value">{{ $exception->getLine() }}</code>
            </div>

            <div class="error-debug-item">
                <span class="error-debug-label">Stack trace</span>
                <pre class="error-debug-pre error-debug-trace">{{ $exception->getTraceAsString() }}</pre>
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('.error-debug-toggle').forEach((button) => {
            button.addEventListener('click', () => {
                const panel = document.getElementById(
                    button.getAttribute('aria-controls')
                );

                if (!panel) return;

                const expanded =
                    button.getAttribute('aria-expanded') === 'true';

                button.setAttribute('aria-expanded', String(!expanded));
                panel.hidden = expanded;

                button.querySelector('.error-debug-toggle-text').textContent =
                    expanded ? 'Show details' : 'Hide details';

                button.querySelector('.error-debug-chevron')
                    ?.classList.toggle('is-open', !expanded);
            });
        });
    </script>
@endif