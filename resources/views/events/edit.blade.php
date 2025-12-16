@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Event</h1>

    <form action="{{ route('events.update', $event) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Event Name -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Event Name</label>
            <input type="text" name="event_name" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                   value="{{ $event->event_name }}" required>
        </div>

        <!-- Description -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>{{ $event->description }}</textarea>
        </div>

        <!-- Venue -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Venue</label>
            <input type="text" name="venue" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                   value="{{ $event->venue }}">
        </div>

        <!-- Date & Time -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Date</label>
                <input type="date" name="date" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       value="{{ \Carbon\Carbon::parse($event->date)->format('Y-m-d') }}" required>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Time</label>
                <input type="time" name="time" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       value="{{ \Carbon\Carbon::parse($event->time)->format('H:i') }}" required>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 mt-4">
            <a href="{{ route('events.index') }}"
               class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
