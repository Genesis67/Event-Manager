@extends('layouts.app')

@section('content')

 @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
<div class="w-full max-w-2xl bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 backdrop-blur-sm bg-opacity-70 p-8 md:p-12">
    <!-- Form Header -->
    <div class="text-center mb-10">
        <h1 class="text-3xl md:text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-indigo-600">
            Create New Event
        </h1>
        
        <p class="text-gray-400 mt-2">Fill in the details for your new event.</p>
          <div class="mb-6">
          
    </div>

    <!-- Event Form -->
    <form method="POST" action="{{route('store')}}" enctype="multipart/form-data">
        @csrf
        <!-- Title Field -->
      
            <label for="title" class="block text-gray-300 text-sm font-semibold mb-2">Event Title</label>
            <input type="text" id="title" name="title" value = "{{old('title', $event->title)}}" placeholder="e.g., Annual Tech Conference"
                class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 text-white placeholder-gray-400 transition duration-200">
        </div>

        <!-- Location Field -->
        <div class="mb-6">
            <label for="location" class="block text-gray-300 text-sm font-semibold mb-2">Location</label>
            <input type="text" id="location" value = "{{old('location', $event->location)}}" name="location" placeholder="e.g., San Francisco, CA"
                class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 text-white placeholder-gray-400 transition duration-200">
        </div>

        <!-- Content Field -->
        <div class="mb-6">
            <label for="content" class="block text-gray-300 text-sm font-semibold mb-2">Event Description</label>
            <textarea id="content" name="content" rows="4" placeholder="Describe your event in detail."
                class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 text-white placeholder-gray-400 transition duration-200 resize-none">{{old('content', $event->content)}}</textarea> 
        </div>

        <!-- Date Field -->
        <div class="mb-8">
            <label for="date" class="block text-gray-300 text-sm font-semibold mb-2">Event Date</label>
            <input type="date" id="date" name="EventDate"
                class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 text-white placeholder-gray-400 transition duration-200">
        </div>
        <div class="mb-6">
            <label for="img_path" class="block text-gray-300 text-sm font-semibold mb-2">Upload Image</label>
            <input type="file" id="img_path" name="img_path"
                class="block w-full text-sm text-gray-400
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0
                       file:text-sm file:font-semibold
                       file:bg-indigo-500 file:text-white
                       hover:file:bg-indigo-600" />
        </div>


        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit"
                class="w-full px-6 py-3 rounded-lg font-bold text-white bg-gradient-to-r from-purple-500 to-indigo-600 hover:opacity-90 transition duration-200 shadow-md transform hover:scale-105">
                Create Event
            </button>
        </div>
    </form>
</div>
@endsection
