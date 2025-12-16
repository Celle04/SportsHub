@extends('layouts.app')

@section('title', 'Admin Profiles')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Admin Profiles</h1>
        <a href="{{ route('admin_profile.create') }}" 
           class="bg-indigo-600 text-white px-4 py-2 rounded-md">Add Profile</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($profiles as $profile)
        <div class="bg-white p-4 shadow rounded-lg">
            <img src="{{ $profile->image ? asset('uploads/admin/'.$profile->image) : asset('default.png') }}" 
                 class="w-24 h-24 mx-auto rounded-full object-cover">

            <h2 class="text-center font-semibold mt-3">{{ $profile->name }}</h2>
            <p class="text-center text-sm text-gray-500">{{ $profile->role }}</p>
            <p class="text-center text-sm">{{ $profile->school_email }}</p>
            <p class="text-center text-sm">{{ $profile->school_id }}</p>

            <div class="flex justify-center gap-3 mt-4">
                <a href="{{ route('admin_profile.edit', $profile->id) }}"
                   class="px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>

                <form action="{{ route('admin_profile.destroy', $profile->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1 bg-red-600 text-white rounded"
                            onclick="return confirm('Delete this profile?')">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
