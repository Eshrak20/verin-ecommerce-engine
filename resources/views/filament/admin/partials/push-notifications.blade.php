<div class="fi-topbar-item">
    <button
        id="admin-push-notifications-button"
        type="button"
        title="Enable mobile notifications"
        aria-label="Enable mobile notifications"
        class="fi-icon-btn"
    >
        <svg aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="fi-icon-btn-icon h-5 w-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0m5.714 0a8.966 8.966 0 0 0 3.328-1.318 1.5 1.5 0 0 0 .672-1.27V11a6.75 6.75 0 1 0-13.5 0v3.494c0 .518.267 1 .672 1.27a8.966 8.966 0 0 0 3.328 1.318" />
        </svg>
    </button>
    <span id="admin-push-status" role="status"></span>
</div>

@once
    <script type="module" src="{{ asset('js/admin-push-notifications.js') }}"></script>
@endonce
