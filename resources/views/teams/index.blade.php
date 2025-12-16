@extends('layouts.app')

@section('title', 'Teams/Clubs')

@section('content')
<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Teams / Clubs</h1>

        <a href="{{ route('teams.create') }}" 
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            Add Team
        </a>
    </div>

    <!-- GRID CARD LAYOUT -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($teams as $team)
        <div class="bg-white shadow rounded-lg p-4 flex flex-col justify-between">

            <div class="team-details mb-4">

                <div class="flex items-center mb-3">
                    @if($team->image)
                        <img src="{{ asset('storage/'.$team->image) }}" 
                             class="h-14 w-14 rounded-full object-cover border">
                    @else
                        <div class="h-14 w-14 bg-gray-300 rounded-full"></div>
                    @endif

                    <div class="ml-3">
                        <h2 class="text-xl font-semibold text-gray-900">{{ $team->name }}</h2>
                        <p class="text-gray-600 text-sm">{{ $team->sport }}</p>
                    </div>
                </div>

                <p><strong>Description:</strong> {{ Str::limit($team->description, 80) }}</p>
                <p><strong>Coach/Manager:</strong> {{ $team->coach_manager }}</p>
                <p><strong>Trainer:</strong> {{ $team->trainer }}</p>
                <p><strong>Contact:</strong> {{ $team->contact_number }}</p>
                <p><strong>Email:</strong> {{ $team->email }}</p>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="flex justify-between items-center">
                <a href="{{ route('teams.edit', $team->id) }}" 
                   class="text-green-600 hover:underline">Edit</a>

                <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="text-red-600 hover:underline"
                            onclick="return confirm('Delete this team?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
            <p class="text-gray-500 col-span-full">No teams found.</p>
        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $teams->links() }}
    </div>

</div>
@endsection
