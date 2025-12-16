@extends('layouts.app')

@section('title', 'Create Team')

@section('content')
<div class="p-6 max-w-xl mx-auto bg-white shadow rounded-lg">

    <h1 class="text-2xl font-bold mb-6">Create Team</h1>

    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block font-semibold text-gray-700">Team Name:</label>
            <input type="text" name="name" id="name" class="form-input mt-1 w-full" required>
        </div>

        <div>
            <label for="sport" class="block font-semibold text-gray-700">Sport:</label>
            <input type="text" name="sport" id="sport" class="form-input mt-1 w-full" required>
        </div>

        <div>
            <label for="description" class="block font-semibold text-gray-700">Description:</label>
            <textarea name="description" id="description" rows="3" class="form-input mt-1 w-full"></textarea>
        </div>

        <div>
            <label for="coach_manager" class="block font-semibold text-gray-700">Coach/Manager:</label>
            <input type="text" name="coach_manager" id="coach_manager" class="form-input mt-1 w-full">
        </div>

        <div>
            <label for="trainer" class="block font-semibold text-gray-700">Trainer:</label>
            <input type="text" name="trainer" id="trainer" class="form-input mt-1 w-full">
        </div>

        <div>
            <label for="contact_number" class="block font-semibold text-gray-700">Contact Number:</label>
            <input type="text" name="contact_number" id="contact_number" class="form-input mt-1 w-full">
        </div>

        <div>
            <label for="email" class="block font-semibold text-gray-700">Email:</label>
            <input type="email" name="email" id="email" class="form-input mt-1 w-full">
        </div>

        <div>
            <label for="image" class="block font-semibold text-gray-700">Team Image:</label>
            <input type="file" name="image" id="image" class="form-input mt-1 w-full">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                Save
            </button>
        </div>

    </form>
    <script src="{{ asset('js/teams.js') }}"></script>

</div>
@endsection
