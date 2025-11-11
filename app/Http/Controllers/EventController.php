<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index(){
        return Event::paginate(10);
    }

    public function show(Event $event){
        return $event;
    }

    public function store(Request $request){
        $request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'event_date'=>'required|date|after:now',
            'total_tickets'=>'required|integer|min:1',
        ]);

        $event = Event::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'event_date'=>$request->event_date,
            'total_tickets'=>$request->total_tickets,
            'available_tickets'=>$request->total_tickets
        ]);

        return response()->json($event,201);
    }

    public function update(Request $request, Event $event){
        $request->validate([
            'title'=>'sometimes|required|string',
            'description'=>'nullable|string',
            'event_date'=>'sometimes|required|date|after:now',
            'total_tickets'=>'sometimes|required|integer|min:1',
        ]);

        if(isset($request->total_tickets)){
            $event->available_tickets += ($request->total_tickets - $event->total_tickets);
        }

        $event->update($request->all());
        return response()->json($event);
    }

    public function destroy(Event $event){
        $event->delete();
        return response()->json(['message'=>'Event deleted']);
    }
}
