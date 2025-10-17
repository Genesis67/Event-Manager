@extends('layouts.app')
@section('content')
<div class="bg-gray-100 font-sans leading-normal tracking-normal flex h-screen">
    <div class="bg-gray-800 text-white w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out">
        <div class="flex items-center space-x-2 px-4">
            <span class="text-2xl font-extrabold">Event Manager</span>
        </div>

        <nav>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                Dashboard
            </a>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 active:bg-gray-700">
                Events
            </a>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                Registrations
            </a>
            <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                Reports
            </a>
        </nav>
    </div>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="flex justify-between items-center py-4 px-6 bg-white border-b-4 border-indigo-600">
            <div class="text-2xl font-semibold text-gray-800">Events</div>
            <div>
                <a href="{{route('create')}}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-200">
                    + Add New Event
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-200 p-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">All Events</h2>
                <div class="overflow-x-auto">
                   
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Event Name
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Date
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Location
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Attendees
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-900">
                          @foreach($events as $event)
    <tr>
        <td class="px-5 py-5 border-b border-gray-200 bg-gray-100 text-sm">{{$event->title}}</td>
        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{$event->EventDate}}</td>
        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{$event->location}}</td>
        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{$event->attendees->count()}}</td>
        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm whitespace-nowrap">
            <a href="{{route('showPage', $event)}}" class="text-green-600 hover:text-green-900 mr-2">View</a>
            <a href="{{route('editPage', $event)}}" class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
            
            <form action="{{route('deleteEvent', $event)}}" method="POST" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-900">
                    Delete
                </button>
            </form>
        </td>
    </tr>
@endforeach
                              
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection