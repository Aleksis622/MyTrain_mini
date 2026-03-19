@extends('layouts.app')

@section('content')

<main class="max-w-6xl mx-auto p-6">

    <div class="flex items-center gap-3 mb-6">
        <input id="search"
               type="text"
               placeholder="Search train..."
               class="flex-1 p-3 rounded border dark:bg-gray-800 text-gray-800 dark:text-gray-200"
               autocomplete="off">

        <button id="openFilter"
                class="px-4 py-2 bg-cyan-500 text-white rounded hover:bg-cyan-600 transition">
            Filter
        </button>
    </div>


    <div class="flex gap-2 mb-6 flex-wrap">
        <button data-day="" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">All</button>
        <button data-day="monday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Mon</button>
        <button data-day="tuesday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Tue</button>
        <button data-day="wednesday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Wed</button>
        <button data-day="thursday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Thu</button>
        <button data-day="friday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Fri</button>
        <button data-day="saturday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Sat</button>
        <button data-day="sunday" class="dayBtn px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Sun</button>
    </div>


    <div id="trainList" class="grid gap-4">
        @foreach($trains as $train)
            @include('components.train-card', ['train' => $train])
        @endforeach
    </div>

</main>


<div id="filterModal"
     class="fixed inset-0 hidden z-[999999] flex items-center justify-center">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative bg-white dark:bg-gray-800 p-6 rounded-xl w-80 animate-fadeIn z-10">
        <h2 class="text-lg font-bold mb-4">Filter Trains</h2>

        <input id="stationFilter"
               placeholder="Departure station"
               class="w-full mb-3 p-2 border rounded dark:bg-gray-700">

        <select id="weekdayFilter"
                class="w-full mb-3 p-2 border rounded dark:bg-gray-700">
            <option value="">Any weekday</option>
            <option value="monday">Monday</option>
            <option value="tuesday">Tuesday</option>
            <option value="wednesday">Wednesday</option>
            <option value="thursday">Thursday</option>
            <option value="friday">Friday</option>
            <option value="saturday">Saturday</option>
            <option value="sunday">Sunday</option>
        </select>

        <div class="flex gap-2 mb-4">
            <input id="timeFrom" type="time" class="w-1/2 p-2 border rounded dark:bg-gray-700">
            <input id="timeTo" type="time" class="w-1/2 p-2 border rounded dark:bg-gray-700">
        </div>

        <div class="flex justify-end gap-2">
            <button id="closeFilter" class="px-3 py-1 bg-gray-300 dark:bg-gray-700 rounded">Cancel</button>
            <button id="applyFilter" class="px-3 py-1 bg-cyan-500 text-white rounded">Apply</button>
        </div>
    </div>
</div>

@endsection