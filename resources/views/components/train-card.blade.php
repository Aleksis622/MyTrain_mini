<div class="trainCard animate-fadeIn bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-1 transform transition-all duration-300"

data-station="{{ strtolower($train->departure_station) }}"
data-weekday="{{ strtolower($train->weekday) }}"
data-time="{{ substr($train->departure_time,0,5) }}">

    <div class="flex justify-between mb-2">

        <h2 class="title font-bold text-cyan-600">

            {{ $train->train_number }} • {{ $train->departure_station }} → {{ $train->arrival_station }}

        </h2>

        <span class="status text-sm
        @if($train->status=='scheduled') text-green-500
        @elseif($train->status=='delayed') text-yellow-500
        @elseif($train->status=='cancelled') text-red-500
        @endif">

            {{ ucfirst($train->status) }}

        </span>

    </div>

    <div class="flex justify-between text-gray-600 dark:text-gray-300 text-sm">

        <span>

            {{ substr($train->departure_time,0,5) }} → {{ substr($train->arrival_time,0,5) }}

        </span>

        <span>

            Platform {{ $train->platform }}

        </span>

        <span>

            {{ $train->weekday }}

        </span>

    </div>

</div>