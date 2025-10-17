@extends('layouts.app')

@section('content')

<div class="max-w-screen-xl mx-auto px-4 py-10 bg-gray-950 text-gray-200 font-poppins">
    <div class="flex flex-col items-center space-y-8">
        <div class="w-full lg:w-3/4">
            <img src="{{ asset('storage/' . $event->img_path) }}" alt="{{ $event->title }}" class="rounded-xl shadow-lg w-full h-96 object-cover">
        </div>

        <div class="w-full lg:w-3/4 text-center space-y-6">
            <h1 class="text-4xl font-extrabold text-white">{{ $event->title }}</h1>
            
            <div class="flex flex-col md:flex-row items-center justify-center text-sm text-gray-400 space-y-2 md:space-y-0 md:space-x-8">
                <span class="inline-flex items-center space-x-2">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ $event->location }}</span>
                </span>
                
                <span class="inline-flex items-center space-x-2">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"></path>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($event->EventDate)->format('F j, Y') }}</span>
                </span>
            </div>
            
            <div class="text-gray-400 text-lg leading-relaxed pt-4 border-t border-gray-700 mt-4">
                <p>{{ $event->content }}</p>
            </div>
        </div>
        
        <div class="mt-8">
            <a href="{{ route('admin') }}" class="inline-flex items-center text-indigo-400 hover:text-indigo-500 transition-colors duration-200">
                <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                </svg>
                Back to Admin page
            </a>
        </div>
    </div>
</div>
@endsection