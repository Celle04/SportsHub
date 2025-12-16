@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Create Event</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="event_name" class="block font-semibold text-gray-700">Event:</label>
            <input type="text" name="event_name" id="event_name"
                   class="form-input mt-1 w-full" value="{{ old('event_name') }}" required>
        </div>

        <div>
            <label for="description" class="block font-semibold text-gray-700">Description:</label>
            <textarea name="description" id="description" rows="3"
                      class="form-input mt-1 w-full" required>{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="venue" class="block font-semibold text-gray-700">Venue:</label>
            <input type="text" name="venue" id="venue"
                   class="form-input mt-1 w-full" value="{{ old('venue') }}" required>
        </div>

        <div class="flex gap-4">
            <div class="flex-1">
                <label for="date" class="block font-semibold text-gray-700">Date:</label>
                <input type="date" name="date" id="date"
                       class="form-input mt-1 w-full" value="{{ old('date') }}" required>
            </div>

            <div class="flex-1">
                <label for="time" class="block font-semibold text-gray-700">Time:</label>
                <input type="time" name="time" id="time"
                       class="form-input mt-1 w-full" value="{{ old('time') }}" required>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                Save
            </button>
        </div>
    </form>
</div>
@endsection
