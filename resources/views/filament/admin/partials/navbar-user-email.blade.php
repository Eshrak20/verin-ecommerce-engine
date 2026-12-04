@php
    $user = filament()->auth()->user();
@endphp

@if ($user)
    <div
        style="
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 40%;
            padding: 8px 14px;
            border: 1px solid #bbf7d0;
            border-radius: 999px;
            background: #f0fdf4;
            color: #166534;
            z-index: 10;
        "
    >
        <span
            style="
                width: 8px;
                height: 8px;
                min-width: 8px;
                border-radius: 50%;
                background: #22c55e;
            "
        ></span>

        <span
            title="{{ $user->email }}"
            style="
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                font-size: 12px;
                font-weight: 600;
            "
        >
            {{ $user->email }}
        </span>
    </div>
@endif