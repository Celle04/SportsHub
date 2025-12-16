@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    use Carbon\Carbon;

    // Define today
    $today = Carbon::now();
    $currentMonth = $today->format('F Y');
    $daysInMonth = $today->daysInMonth;
    $startDay = Carbon::create($today->year, $today->month, 1)->dayOfWeekIso;

    // Get event dates in the current month
    $eventDates = $events->pluck('date')
        ->map(fn($d) => Carbon::parse($d)->day)
        ->toArray();
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- LEFT SIDE -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Banner -->
        <div class="content-card overflow-hidden rounded-lg shadow-md">
            <div class="h-64 bg-cover bg-center relative rounded-t-lg"
                 style="background-image: url('{{ asset('img/mabuhay.webp') }}')">
                <i data-lucide="camera"
                   class="absolute top-4 right-4 text-white p-2 bg-black bg-opacity-30 rounded-full cursor-pointer hover:bg-opacity-50"></i>
            </div>
        </div>

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    
    <!-- Total Athletes -->
    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center justify-between hover:shadow-md transition">
        <div>
            <p class="text-sm text-gray-500 uppercase tracking-wide">Total Athletes</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">
                {{ $totalAthletes }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Registered athletes</p>
        </div>
        <div class="p-4 bg-indigo-100 rounded-full">
            <i data-lucide="users" class="w-7 h-7 text-indigo-600"></i>
        </div>
    </div>

    <!-- Active Clubs -->
    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center justify-between hover:shadow-md transition">
        <div>
            <p class="text-sm text-gray-500 uppercase tracking-wide">Active Teams/Clubs</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">
                {{ $totalTeams }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Sports teams/clubs</p>
        </div>
        <div class="p-4 bg-green-100 rounded-full">
            <i data-lucide="layers" class="w-7 h-7 text-green-600"></i>
        </div>
    </div>

</div>


        <!-- Highlights -->
        <div>
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Highlights</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($highlights as $highlight)
                    <div class="flex flex-col items-center bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition">
                        <img src="{{ $highlight->img ? asset('storage/'.$highlight->img) : asset('img/default.png') }}"
                             alt="{{ $highlight->name }}"
                             class="w-28 h-28 rounded-lg object-cover mb-3">
                        <p class="text-sm font-semibold text-gray-800">{{ $highlight->name }}</p>
                        <p class="text-xs text-gray-500 mb-2">{{ $highlight->title }}</p>
                        <div class="flex space-x-3 text-gray-400 mt-2">
                            <a href="{{ route('highlights.edit', $highlight) }}">
                                <i data-lucide="pencil" class="w-5 h-5 hover:text-green-500"></i>
                            </a>
                            <form action="{{ route('highlights.destroy', $highlight) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this highlight?')">
                                    <i data-lucide="trash-2" class="w-5 h-5 hover:text-red-500"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <!-- Add New Highlight -->
                <a href="{{ route('highlights.create') }}"
                   class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-indigo-500 hover:bg-gray-50 transition">
                    <i data-lucide="plus" class="w-8 h-8 text-gray-500 mb-2"></i>
                    <span class="text-sm text-gray-500">Add Highlight</span>
                </a>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Calendar -->
        <div class="content-card p-6 bg-white rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-4 text-gray-700 text-center">{{ strtoupper($currentMonth) }}</h3>
            <div class="grid grid-cols-7 gap-2 text-center text-sm mb-2">
                @foreach(['M','T','W','T','F','S','S'] as $day)
                    <span class="font-bold text-indigo-600">{{ $day }}</span>
                @endforeach
            </div>
            <div class="grid grid-cols-7 gap-2 text-center text-sm">
                @for($i = 1; $i < $startDay; $i++)
                    <span></span>
                @endfor
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $isToday = $day == $today->day;
                        $hasEvent = in_array($day, $eventDates);
                    @endphp
                    <span class="p-2 rounded-full cursor-pointer
                        {{ $isToday ? 'bg-indigo-600 text-white font-bold' : '' }}
                        {{ $hasEvent ? 'bg-indigo-100 text-indigo-700 font-medium' : 'text-gray-700 hover:bg-indigo-100' }}">
                        {{ $day }}
                    </span>
                @endfor
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="content-card p-6 bg-white rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Upcoming Events</h3>
            <div class="space-y-3">
                @forelse($events as $event)
                    <div class="flex items-start justify-between py-2 border-b">
                        <div class="text-sm">
                            <p class="font-medium text-gray-800">{{ $event->event_name }}</p>
                            <p class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                                at {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}
                            </p>
                            @if($event->venue)
                                <p class="text-xs text-indigo-500">@ {{ $event->venue }}</p>
                            @endif
                        </div>
                        <div class="flex space-x-2 text-gray-400">
                            <a href="{{ route('events.edit', $event) }}">
                                <i data-lucide="pencil" class="w-4 h-4 hover:text-green-500"></i>
                            </a>
                            <form action="{{ route('events.destroy', $event) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this event?')">
                                    <i data-lucide="trash-2" class="w-4 h-4 hover:text-red-500"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No upcoming events</p>
                @endforelse
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('events.index') }}" class="text-indigo-600 text-sm font-medium hover:underline">
                   View All
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
