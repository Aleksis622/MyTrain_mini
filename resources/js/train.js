window.activeDay = null;

document.addEventListener('DOMContentLoaded', () => {

   
    document.addEventListener('click', function(e){

        const modal = document.getElementById('filterModal');

        if(e.target.id === 'openFilter'){
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        if(e.target.id === 'closeFilter'){
            modal.classList.add('hidden');
        }

        if(e.target.id === 'applyFilter'){
            filterTrains();
            modal.classList.add('hidden');
        }

        if(e.target.id === 'filterModal'){
            modal.classList.add('hidden');
        }

    });

    
    document.getElementById('search')?.addEventListener('input', filterTrains);

    
    document.querySelectorAll('.dayBtn').forEach(btn => {

        btn.addEventListener('click', () => {

            
            document.querySelectorAll('.dayBtn')
                .forEach(b => b.classList.remove('active-day'));

            btn.classList.add('active-day');

            
            window.activeDay = btn.dataset.day || null;

            filterTrains();
        });

    });

});

window.filterTrains = function() {

    const search     = document.getElementById('search')?.value.toLowerCase() || '';
    const station    = document.getElementById('stationFilter')?.value.toLowerCase() || '';
    const weekday    = document.getElementById('weekdayFilter')?.value.toLowerCase() || '';
    const activeDay  = window.activeDay || '';
    const timeFrom   = document.getElementById('timeFrom')?.value || '';
    const timeTo     = document.getElementById('timeTo')?.value || '';

    function normalize(str) {
        return str
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/[^a-z0-9]/g, "");
    }

    function toMinutes(t) {
        if (!t) return null;
        const [h, m] = t.split(':').map(Number);
        return h * 60 + m;
    }

    const stationNorm = normalize(station);
    const searchNorm  = normalize(search);
    const fromMin     = toMinutes(timeFrom);
    const toMin       = toMinutes(timeTo);

    document.querySelectorAll('.trainCard').forEach(card => {

        const title       = normalize(card.querySelector('.title')?.textContent || '');
        const stationData = normalize(card.dataset.station || '');
        const weekdayData = (card.dataset.weekday || '').toLowerCase();
        const timeData    = toMinutes(card.dataset.time || '');

        let show = false;

       
        let matchesStation = true;
        if (stationNorm) {
            matchesStation = stationData.includes(stationNorm);
        }

       
        let matchesTime = true;

        if (fromMin !== null && timeData < fromMin) matchesTime = false;
        if (toMin   !== null && timeData > toMin)   matchesTime = false;

       
        let matchesSearch  = searchNorm && (title.includes(searchNorm) || stationData.includes(searchNorm));
        let matchesWeekday = weekday && weekdayData === weekday;
        let matchesDayBtn  = activeDay && weekdayData === activeDay;

        
        let noFilters =
            !search &&
            !station &&
            !weekday &&
            !activeDay &&
            !timeFrom &&
            !timeTo;

       
        show =
            noFilters ||
            (
                matchesStation && matchesTime && (
                    matchesSearch ||
                    matchesWeekday ||
                    matchesDayBtn ||
                    (!search && !weekday && !activeDay && !timeFrom && !timeTo)
                )
            );

        card.style.display = show ? '' : 'none';
    });
};





