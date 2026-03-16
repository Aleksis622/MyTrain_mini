<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TrainFilter
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->request->search, fn($q) => $this->search($q))
            ->when($this->request->weekday, fn($q) => $this->weekday($q))
            ->when($this->request->status, fn($q) => $this->status($q))
            ->when($this->request->departure_station, fn($q) => $this->departureStation($q))
            ->when($this->request->arrival_station, fn($q) => $this->arrivalStation($q));
    }

    protected function search(Builder $query): Builder
    {
        $search = $this->request->search;

        return $query->where(function ($q) use ($search) {
            $q->where('train_number', 'like', "%$search%")
              ->orWhere('departure_station', 'like', "%$search%")
              ->orWhere('arrival_station', 'like', "%$search%");
        });
    }

    protected function weekday(Builder $query): Builder
    {
        return $query->where('weekday', $this->request->weekday);
    }

    protected function status(Builder $query): Builder
    {
        return $query->where('status', $this->request->status);
    }

    protected function departureStation(Builder $query): Builder
    {
        return $query->where('departure_station', 'like', "%{$this->request->departure_station}%");
    }

    protected function arrivalStation(Builder $query): Builder
    {
        return $query->where('arrival_station', 'like', "%{$this->request->arrival_station}%");
    }
}