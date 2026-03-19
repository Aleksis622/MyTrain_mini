@php
    use Carbon\Carbon;

    $departureShort = Carbon::parse($train->departure_time)->format('H:i');
    $arrivalShort = Carbon::parse($train->arrival_time)->format('H:i');

    $statusClasses = [
        'scheduled' => 'bg-green-600 text-white',
        'delayed'   => 'bg-yellow-500 text-white',
        'cancelled' => 'bg-red-600 text-white',
    ];
    $badgeClass = $statusClasses[$train->status] ?? 'bg-gray-500 text-white';
@endphp

<div
    class="trainCard card-glass animate-fadeIn p-6 rounded-2xl shadow-md hover:shadow-xl transform transition-all duration-300"
    data-station="{{ strtolower($train->departure_station) }}"
    data-weekday="{{ strtolower($train->weekday) }}"
    data-time="{{ $departureShort }}">

    <div class="flex justify-between mb-2 items-start">
        <h2 class="title font-bold text-cyan-600">
            {{ $train->train_number }} • {{ $train->departure_station }} → {{ $train->arrival_station }}
        </h2>

        <span class="text-sm px-2 py-1 rounded-full {{ $badgeClass }}">
            {{ ucfirst($train->status) }}
        </span>
    </div>

    <div class="flex justify-between text-gray-600 dark:text-gray-300 text-sm">
        <span>{{ $departureShort }} → {{ $arrivalShort }}</span>
        <span>Platform {{ $train->platform ?? '-' }}</span>
        <span>{{ $train->weekday }}</span>
    </div>
</div>
