<?php

namespace App\Http\Controllers;

use App\Models\Train;
use App\Models\TrainSchedule;
use App\Filters\TrainFilter;
use Illuminate\Http\Request;

class TrainScheduleController extends Controller
{
    public function index(Request $request)
    {
        $filter = new TrainFilter($request);

        
        $trains = Train::latest()->paginate(10);

        $trainSchedules = $filter
            ->apply(TrainSchedule::query())
            ->orderBy('departure_time')
            ->paginate(10)
            ->withQueryString();

        
        return view('trains.index', compact('trains', 'trainSchedules'));
    }
}
