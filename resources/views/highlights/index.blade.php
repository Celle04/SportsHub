@extends('layouts.app')

@section('title', 'Admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Highlights</h1>

<a href="{{ route('highlights.create') }}" 
   class="px-4 py-2 bg-indigo-600 text-white rounded-md mb-4 inline-block">Add Highlight</a>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($highlights as $item)
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($item->image)
        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-40 object-cover">
        @endif

        <div class="p-4">
            <h2 class="text-lg font-bold">{{ $item->title }}</h2>
            <p class="text-gray-600">{{ $item->description }}</p>

            <form action="{{ route('highlights.destroy', $item->id) }}" method="POST" class="mt-3">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
