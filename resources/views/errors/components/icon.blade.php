<div class="error-icon-wrapper">
    <div class="error-icon-circle">
        @switch((int) ($code ?? 500))
            @case(401)
                <i class="fa-solid fa-lock"></i>
                @break

            @case(403)
                <i class="fa-solid fa-shield-halved"></i>
                @break

            @case(404)
                <i class="fa-solid fa-magnifying-glass"></i>
                @break

            @case(419)
                <i class="fa-solid fa-clock-rotate-left"></i>
                @break

            @case(429)
                <i class="fa-solid fa-gauge-high"></i>
                @break

            @case(500)
                <i class="fa-solid fa-triangle-exclamation"></i>
                @break

            @case(503)
                <i class="fa-solid fa-screwdriver-wrench"></i>
                @break

            @default
                <i class="fa-solid fa-circle-exclamation"></i>
        @endswitch
    </div>

    <span class="error-icon-decoration error-icon-decoration-one"></span>
    <span class="error-icon-decoration error-icon-decoration-two"></span>
</div>