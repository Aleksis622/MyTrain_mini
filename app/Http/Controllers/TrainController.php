<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    public function index(Request $request)
    {
        $query = Train::query();

        if($request->status){
            $query->where('status',$request->status);
        }

        if($request->departure_station){
            $query->where('departure_station','like','%'.$request->departure_station.'%');
        }

        if($request->arrival_station){
            $query->where('arrival_station','like','%'.$request->arrival_station.'%');
        }

        $trains = $query->orderBy('departure_time')
                        ->paginate(10)
                        ->withQueryString();

        return view('trains.index',compact('trains'));
    }
}