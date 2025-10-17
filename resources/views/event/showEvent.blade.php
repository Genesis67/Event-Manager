@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-6">


    <!-- Event Card -->
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8 space-y-6">
        
        <!-- Title -->
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
            {{ $event->title }}
        </h1>

        <!-- Meta info -->
        <div class="flex items-center text-gray-600 dark:text-gray-300 text-sm space-x-6">
            <span class="flex items-center">📍 {{ $event->location }}</span>
            <span class="flex items-center">📅 {{ $event->EventDate }}</span>
        </div>

        <!-- Content -->
        <div class="text-gray-700 dark:text-gray-200 leading-relaxed">
            {{ $event->content }}
        </div>

        <!-- Image -->
        <div class="w-full">
            <img src="{{ asset('storage/' . $event->img_path) }}" 
                 alt="{{ $event->title }}" 
                 class="rounded-xl shadow-lg w-full h-96 object-cover">
        </div>

        <!-- RSVP Section -->
        <div class="pt-4">
            @if(auth()->check())
                @if(auth()->user()->events->contains($event->id))
                    <form method="POST" action="{{ route('rsvp.destroy', $event) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full sm:w-auto bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg transition">
                            Cancel RSVP
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('rsvp.store', $event) }}">
                        @csrf
                        <button type="submit" 
                                class="w-full sm:w-auto bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition">
                            RSVP
                        </button>
                    </form>
                @endif
            @endif
            @guest
    <p class="mt-4 text-gray-500">
        Please <a href="{{ route('login') }}" class="text-blue-600 hover:underline">log in</a> to RSVP for this event.
    </p>
@endguest
        </div>
    </div>
</div>
@endsection
