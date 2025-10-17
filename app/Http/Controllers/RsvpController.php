<?php

namespace App\Http\Controllers;


use App\Models\Event;
use Illuminate\Support\Facades\Notification;
use App\Notifications\RsvpConfirmation;

use Illuminate\Http\Request;

class RsvpController extends Controller
{
    //
    public function store(Event $event ){
        //create a variable to get the currently logged in user 
        $user = auth()->user();
        //attach user to event 
        if (! $user->events->contains($event->id)) {
              auth()->user()->events()->attach($event);
        //send notification to user
       
        }
       $user->notify(new RsvpConfirmation($event));
        return back()->with('success', 'You have registered for this event!');

        
    }
    public function destroy(Event $event){
        auth()->user()->events()->detach($event);
         return back()->with('success', 'You have Unregistered for this event!');
    }
}
