@extends('layouts.app')

@section('title', 'Add Admin Profile')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Add Admin Profile</h1>

    <form action="{{ route('admin_profile.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="block mb-2 font-medium">Image</label>
        <input type="file" name="image" class="mb-4 border p-2 w-full">

        <label class="block mb-2 font-medium">Full Name</label>
        <input type="text" name="name" class="border p-2 w-full mb-4" required>

        <label class="block mb-2 font-medium">Role</label>
        <input type="text" name="role" class="border p-2 w-full mb-4" required>

        <label class="block mb-2 font-medium">School Email</label>
        <input type="email" name="school_email" class="border p-2 w-full mb-4" required>

        <label class="block mb-2 font-medium">School ID</label>
        <input type="text" name="school_id" class="border p-2 w-full mb-4" required>

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection
