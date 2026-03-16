<?php

namespace App\Services;

use App\Models\Train;
use App\Exceptions\TrainSeederException;
use Carbon\Carbon;

class TrainScheduleGenerator
{
    public function generateWeekly(): void
    {
        $routes = [
            ['Rīga', 'Jelgava', 45],
            ['Rīga', 'Daugavpils', 195],
            ['Rīga', 'Liepāja', 200],
            ['Jelgava', 'Rīga', 45],
            ['Liepāja', 'Rīga', 200],
        ];

        if (empty($routes)) {
            throw new TrainSeederException('No routes defined.');
        }

        $startDate = Carbon::today();

        for ($day = 0; $day < 7; $day++) {

            $date = $startDate->copy()->addDays($day);
            $weekday = $date->format('l');

            foreach ($routes as $index => $route) {

                if (count($route) !== 3) {
                    throw new TrainSeederException('Invalid route structure.');
                }

                [$from, $to, $durationMinutes] = $route;

                $departureTime = Carbon::createFromTime(6 + ($index * 2), 0);
                $arrivalTime = $departureTime->copy()->addMinutes($durationMinutes);

                $exists = Train::where('travel_date', $date)
                    ->where('departure_station', $from)
                    ->where('arrival_station', $to)
                    ->where('departure_time', $departureTime->format('H:i:s'))
                    ->exists();

                if ($exists) {
                    continue;
                }

                Train::create([
                    'train_number' => 'TR' . rand(100, 999),
                    'route' => "{$from} - {$to}",
                    'departure_station' => $from,
                    'arrival_station' => $to,
                    'travel_date' => $date,
                    'weekday' => $weekday,
                    'departure_time' => $departureTime->format('H:i:s'),
                    'arrival_time' => $arrivalTime->format('H:i:s'),
                    'carrier' => 'Vivi',
                    'platform' => rand(1, 4),
                    'status' => collect([
                        'scheduled',
                        'scheduled',
                        'delayed',
                        'cancelled'
                    ])->random(),
                ]);
            }
        }
    }
}