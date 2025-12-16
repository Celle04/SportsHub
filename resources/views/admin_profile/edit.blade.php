@extends('layouts.app')

@section('title', 'Edit Admin Profile')

@section('content')
<div class="p-6 max-w-xl mx-auto bg-white shadow rounded-lg">

    <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

    <form action="{{ route('admin_profile.update', $adminProfile->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold text-gray-700">Name:</label>
            <input type="text" name="name" class="form-input w-full" 
                   value="{{ $adminProfile->name }}" required>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Role:</label>
            <input type="text" name="role" class="form-input w-full"
                   value="{{ $adminProfile->role }}" required>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Official School Email:</label>
            <input type="email" name="school_email" class="form-input w-full"
                   value="{{ $adminProfile->school_email }}" required>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">School ID:</label>
            <input type="text" name="school_id" class="form-input w-full"
                   value="{{ $adminProfile->school_id }}" required>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Contact Information:</label>
            <input type="text" name="contact_info" class="form-input w-full"
                   value="{{ $adminProfile->contact_info }}">
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin_profile.index') }}" 
               class="bg-gray-300 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-400">
                Cancel
            </a>

            <button type="submit" 
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                Update
            </button>
        </div>
    </form>

</div>
@endsection
