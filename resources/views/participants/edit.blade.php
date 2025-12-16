@extends('layouts.app')

@section('title', 'Edit Participant')
@section('page', 'participants')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Participant</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('participants.update', $participant->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold">Full Name</label>
            <input type="text" name="name" value="{{ $participant->name }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Club</label>
            <input type="text" name="club" value="{{ $participant->club }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Year & Section</label>
            <input type="text" name="year_section" value="{{ $participant->year_section }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Joined (Year)</label>
            <input type="number" name="joined" value="{{ $participant->joined }}" min="2000" max="2099" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Avatar (optional)</label>
            <input type="file" name="avatar" class="w-full">
        </div>

        @if ($participant->avatar)
            <div class="mt-2">
                <p class="font-semibold">Current Avatar:</p>
                <img src="{{ asset('img/snnhslogo.png/'.$participant->avatar) }}" class="h-20 rounded mt-2 border">
            </div>
        @endif

        <div class="flex justify-between">
            <a href="{{ route('participants.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Back</a>
            <button type="submit" class="px-4 py-2 bg-indigo-700 text-white rounded-lg hover:bg-indigo-800">
                Update Participant
            </button>
        </div>
    </form>
</div>
@endsection
