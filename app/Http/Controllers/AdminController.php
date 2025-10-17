<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class AdminController extends Controller
{
      use AuthorizesRequests;
    //view admin page
    
        public function index(){
            
            // if (Gate::denies('admin-Page')) {
            //     abort('403', 'unauthorized action');
            // }
        $events = Event::orderBy('EventDate')->get();
        return view ('event.admin', compact('events'));
    }
     public function create(Event $event)
    {
       
        return view('event.create', compact('event'));
    }
    public function store(StoreEventRequest $request)
    {
        //validate
        $validated = $request->validated();
        $img_path = $request->file('img_path')->store('image', 'public');
        $validated['img_path'] = $img_path;
  // CRITICAL: Assign the currently logged-in user as the creator
           $validated['user_id'] = auth()->id(); 
        $event = Event::create($validated);
       
        $event->save();
        return redirect()->route('admin')->with('success', 'Event Created Successfully');
    }
    public function show(Event $event){
        
        return view('event.showPage', compact('event'));
    }
    public function edit(Event $event){
        //edit page
        $this->authorize('update', $event);
        return view('event.editPage', compact('event'));
    }
    
    public function update(UpdateEventRequest $request, Event $event){
        
          $validated = $request->validated();
        if($request->hasFile('img_path')){
            //delete old image if it exists 
            if($event->img_path){
            Storage::disk('public')->delete($event->img_path);
        }
          $img_path = $request->file('img_path')->store('image', 'public');
        $validated['img_path'] = $img_path;
        }
      //store image
      
        //update event
         $this->authorize('update', $event);
        $event->update($validated);
             return redirect()->route('admin')->with('success', 'Event Updated Successfully');
    }
    public function destroy(Event $event){
        $this->authorize('delete', $event);
            $event->delete();
          return redirect()->back()->with('success', 'Event deleted successfully!');
    }
       
        
    
}
