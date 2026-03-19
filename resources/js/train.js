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

            window.activeDay = btn.dataset.day || null;
            filterTrains();

        });

    });

});

window.filterTrains = function(){

    const search = document.getElementById('search')?.value.toLowerCase() || '';
    const station = document.getElementById('stationFilter')?.value.toLowerCase() || '';
    const weekday = document.getElementById('weekdayFilter')?.value.toLowerCase() || '';

    document.querySelectorAll('.trainCard').forEach(card => {

        const title = card.querySelector('.title')?.textContent.toLowerCase() || '';

        const stationData = card.dataset.station || '';
        const weekdayData = card.dataset.weekday || '';

        let show = true;

        if(search && !title.includes(search)) show = false;
        if(station && !stationData.includes(station)) show = false;
        if(weekday && weekdayData !== weekday) show = false;
        if(window.activeDay && weekdayData !== window.activeDay) show = false;

        card.style.display = show ? '' : 'none';
    });
};