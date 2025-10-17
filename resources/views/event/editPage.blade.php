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
<div class="max-w-screen-md mx-auto px-4 py-10 bg-gray-950 text-gray-200" style="font-family: 'Poppins', sans-serif;">
    <h1 class="text-3xl font-bold text-white mb-8"></h1>
 
    <div class="bg-gray-800 p-8 rounded-xl shadow-lg">
        <form action="{{route('update', $event)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-400">Event Title</label>
                    <div class="mt-1">
                        <input type="text" id="title" name="title" value="{{old('title', $event->title)}}" class="block w-full rounded-md bg-gray-700 border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-gray-400">Date</label>
                    <div class="mt-1">
                        <input type="date" id="date" name="EventDate" value="" class="block w-full rounded-md bg-gray-700 border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-400">Location</label>
                    <div class="mt-1">
                        <input type="text" id="location" name="location" value="{{old('location', $event->location)}}" class="block w-full rounded-md bg-gray-700 border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-400">Description</label>
                    <div class="mt-1">
                        <textarea id="content" name="content" rows="4" class="block w-full rounded-md bg-gray-700 border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{old('content', $event->content)}}</textarea>
                    </div>
                </div>

                <div>
                    <label for="img_path" class="block text-sm font-medium text-gray-400">Event Image</label>
                    <div class="mt-1">
                        <input type="file" id="img_path" name="img_path" class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                   
                </div>

                <div class="flex justify-end space-x-4 pt-4 border-t border-gray-700">
                    <button type="submit" class="px-6 py-3 rounded-lg font-bold text-white bg-gradient-to-r from-purple-500 to-indigo-600 transition-colors duration-200 hover:opacity-90">
                        Update Event
                    </button>
                    <a href="#" class="px-6 py-3 rounded-lg font-bold text-gray-400 bg-gray-700 transition-colors duration-200 hover:bg-gray-600">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection