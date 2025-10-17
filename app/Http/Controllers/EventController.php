<?php
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;


class EventController extends Controller
{
    //
    public function index()
    {
       
        
        //get and show list of events 
        $events = Event::orderBy('EventDate')->simplePaginate(6);
        return view('welcome', compact('events'));
    }


    public function show(Event $event)
    {
        return view('event.showEvent', compact('event'));
    }

   
}
