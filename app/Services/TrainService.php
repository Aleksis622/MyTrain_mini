<?php

namespace App\Services;

use App\Models\Train;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Exception;

class TrainService
{
    public function getFilteredTrains(array $filters): LengthAwarePaginator
    {
        try {

            $trainQuery = Train::query();

            
            if (!empty($filters['search'])) {
                $searchTerm = $filters['search'];

                $trainQuery->where(function ($query) use ($searchTerm) {
                    $query->where('train_number', 'like', "%{$searchTerm}%")
                        ->orWhere('departure_station', 'like', "%{$searchTerm}%")
                        ->orWhere('arrival_station', 'like', "%{$searchTerm}%");
                });
            }

            
            if (!empty($filters['weekday'])) {
                $trainQuery->where('weekday', $filters['weekday']);
            }

           
            if (!empty($filters['status'])) {
                $trainQuery->where('status', $filters['status']);
            }

            return $trainQuery
                ->orderBy('departure_time')
                ->paginate(10)
                ->withQueryString();

        } catch (Exception $exception) {

            Log::error('Train filtering failed: ' . $exception->getMessage());

            throw new \RuntimeException('Unable to retrieve train schedules.');
        }
    }
}