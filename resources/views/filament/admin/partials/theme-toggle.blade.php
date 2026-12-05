<button type="button" id="admin-theme-toggle"
    onclick="
        const root = document.documentElement;
        const isDark = root.classList.contains('dark');
        const nextTheme = isDark ? 'light' : 'dark';

        localStorage.setItem('theme', nextTheme);
        root.classList.toggle('dark', nextTheme === 'dark');

        this.innerHTML = nextTheme === 'dark'
            ? '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><circle cx=\'12\' cy=\'12\' r=\'4\'/><path d=\'M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42\'/></svg>'
            : '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'20\' height=\'20\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.463.402.807a6.5 6.5 0 0 0 8.268 8.268c.344-.215.829-.003.803.397Z\'/></svg>';

        this.title = nextTheme === 'dark'
            ? 'Switch to light mode'
            : 'Switch to dark mode';

        this.setAttribute('aria-label', this.title);
    "
    title="Switch theme" aria-label="Switch theme"
    style="
       position: absolute;
            left: 60%;
            transform: translateX(-60%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        padding: 0;
        border: 1px solid #fde68a;
        border-radius: 12px;
        background: #fffbeb;
        color: #92400e;
        cursor: pointer;
        transition: background 150ms ease;
    ">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path
            d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.463.402.807a6.5 6.5 0 0 0 8.268 8.268c.344-.215.829-.003.803.397Z" />
    </svg>
</button>
