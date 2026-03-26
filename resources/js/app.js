import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {

    // -------------------------
    // CLOCK
    // -------------------------
    function startClock() {
        const clock = document.getElementById('clock');
        if (!clock) return;

        function updateClock() {
            const now = new Date();
            clock.textContent = now.toLocaleTimeString('en-GB', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        updateClock();
        setInterval(updateClock, 1000);
    }
    startClock();


    // -------------------------
    // THEME SYSTEM
    // -------------------------
    const THEME_KEY = 'theme';
    const html = document.documentElement;
    const toggleBtn = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');
    const overlay = document.getElementById('themeOverlay');

    function applyTheme(theme) {
        overlay.style.opacity = '1';
        html.classList.add('theme-fade');
        icon.classList.add('fade-out');

        setTimeout(() => {
            if (theme === 'dark') {
                html.classList.add('dark');
                icon.textContent = '🌙';
            } else {
                html.classList.remove('dark');
                icon.textContent = '☀️';
            }

            icon.classList.remove('fade-out');
            icon.classList.add('fade-in');
            setTimeout(() => icon.classList.remove('fade-in'), 300);

            html.classList.remove('theme-fade');
            html.classList.add('theme-fade-active');
            setTimeout(() => html.classList.remove('theme-fade-active'), 400);

            overlay.style.opacity = '0';
        }, 150);
    }

    const storedTheme = localStorage.getItem(THEME_KEY);
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialTheme = storedTheme ?? (prefersDark ? 'dark' : 'light');
    applyTheme(initialTheme);

    toggleBtn?.addEventListener('click', () => {
        const nextTheme = html.classList.contains('dark') ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, nextTheme);
        applyTheme(nextTheme);
    });

});
