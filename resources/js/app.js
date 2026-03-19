import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {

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

    const filterModal = document.getElementById('filterModal');
    const openFilter = document.getElementById('openFilter');
    const closeFilter = document.getElementById('closeFilter');

    openFilter.addEventListener('click', () => {
        filterModal.classList.remove('hidden');
    });

    closeFilter.addEventListener('click', () => {
        filterModal.classList.add('hidden');
    });

    filterModal.addEventListener('click', (e) => {
        if (e.target === filterModal) {
            filterModal.classList.add('hidden');
        }
    });

    const trainCards = document.querySelectorAll('.trainCard');


    const dayButtons = document.querySelectorAll('.dayBtn');

    dayButtons.forEach(btn => {
        btn.addEventListener('click', () => {

            dayButtons.forEach(b => b.classList.remove('active-day'));
            btn.classList.add('active-day');

            const selectedDay = btn.dataset.day;

            trainCards.forEach(card => {
                const cardDay = card.dataset.weekday;

                if (selectedDay === "" || selectedDay === cardDay) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });


    const searchInput = document.getElementById('search');

    searchInput.addEventListener('input', () => {
        const term = searchInput.value.toLowerCase();

        trainCards.forEach(card => {
            const text = card.innerText.toLowerCase();
            card.style.display = text.includes(term) ? "block" : "none";
        });
    });


    const applyFilterBtn = document.getElementById('applyFilter');
    const stationInput   = document.getElementById('stationFilter');
    const weekdaySelect  = document.getElementById('weekdayFilter');
    const timeFromInput  = document.getElementById('timeFrom');
    const timeToInput    = document.getElementById('timeTo');

    applyFilterBtn.addEventListener('click', () => {

        const stationTerm = stationInput.value.trim().toLowerCase();
        const weekdayTerm = weekdaySelect.value;
        const timeFrom    = timeFromInput.value;
        const timeTo      = timeToInput.value;

        trainCards.forEach(card => {
            const cardStation = card.dataset.station.toLowerCase();
            const cardWeekday = card.dataset.weekday;
            const cardTime    = card.dataset.time;

            let visible = true;

            
            if (stationTerm && !cardStation.includes(stationTerm)) {
                visible = false;
            }

            
            if (visible && weekdayTerm && cardWeekday !== weekdayTerm) {
                visible = false;
            }

            
            if (visible && timeFrom && cardTime < timeFrom) {
                visible = false;
            }

            
            if (visible && timeTo && cardTime > timeTo) {
                visible = false;
            }

            card.style.display = visible ? "block" : "none";
        });

        
        filterModal.classList.add('hidden');
    });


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

    toggleBtn.addEventListener('click', () => {
        const nextTheme = html.classList.contains('dark') ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, nextTheme);
        applyTheme(nextTheme);
    });

});
