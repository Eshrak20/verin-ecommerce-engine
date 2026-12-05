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
            border: 1px solid #fde68a;
            border-radius: 999px;
            background: #fffbeb;
            color: #78350f;
            z-index: 10;
        "
    >
        <span
            style="
                width: 8px;
                height: 8px;
                min-width: 8px;
                border-radius: 50%;
                background: #f59e0b;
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