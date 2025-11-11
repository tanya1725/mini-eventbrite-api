<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'event_id'=>'required|exists:events,id',
            'tickets_booked'=>'required|integer|min:1',
        ]);

        $event = Event::findOrFail($request->event_id);

        if($request->tickets_booked > $event->available_tickets){
            return response()->json(['message'=>'Not enough tickets available.'],422);
        }

        DB::transaction(function() use($request, $event){
            Booking::create([
                'user_id'=>auth()->id(),
                'event_id'=>$event->id,
                'tickets_booked'=>$request->tickets_booked
            ]);

            $event->decrement('available_tickets',$request->tickets_booked);
        });

        return response()->json(['message'=>'Booking successful']);
    }
}
