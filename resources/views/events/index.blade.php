@extends('layouts.app')

@section('title', 'Upcoming Events')

@section('content')
<div class="events-container p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Upcoming Events</h1>
        <a href="{{ route('events.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            Add Event
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($events as $event)
        <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">
            <div class="event-details mb-4">
                <h2 class="text-xl font-semibold mb-2">
                    {{ $event->event_name }}
                    @if(\Carbon\Carbon::parse($event->date)->isToday())
                        <span class="text-sm text-white bg-red-500 px-2 py-1 rounded ml-2">Today</span>
                    @endif
                </h2>
                <p><strong>Description:</strong> {{ $event->description }}</p>
                <p><strong>Venue:</strong> {{ $event->venue }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</p>
                <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('H:i') }}</p>
            </div>
            <div class="flex justify-between items-center">
                <a href="{{ route('events.edit', $event->id) }}" class="text-green-600 hover:underline">Edit</a>
                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline"
                        onclick="return confirm('Delete this event?')">Delete</button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-full">No upcoming events found.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>

</div>
@endsection
