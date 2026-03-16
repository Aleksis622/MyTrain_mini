<div
x-show="filterOpen"
x-transition
x-cloak
class="fixed inset-0 bg-black/30 flex justify-center items-start pt-20 z-50">

    <div
    @click.away="filterOpen=false"
    class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-xl w-80 space-y-4">

        <h2 class="text-lg font-bold">

            Filter Trains

        </h2>


        <input
        id="stationFilter"
        type="text"
        placeholder="Departure station"
        class="w-full p-2 border rounded">


        <select
        id="weekdayFilter"
        class="w-full p-2 border rounded">

            <option value="">Any weekday</option>
            <option value="monday">Monday</option>
            <option value="tuesday">Tuesday</option>
            <option value="wednesday">Wednesday</option>
            <option value="thursday">Thursday</option>
            <option value="friday">Friday</option>
            <option value="saturday">Saturday</option>
            <option value="sunday">Sunday</option>

        </select>


        <div class="flex gap-2">

            <input
            id="timeFrom"
            type="time"
            class="w-1/2 p-2 border rounded">

            <input
            id="timeTo"
            type="time"
            class="w-1/2 p-2 border rounded">

        </div>


        <button
        onclick="applyFilter()"
        class="bg-cyan-600 text-white px-4 py-2 rounded hover:bg-cyan-700 w-full">

            Apply Filters

        </button>

    </div>

</div>