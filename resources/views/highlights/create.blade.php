@extends('layouts.app')

@section('title', 'Add Highlight')

@section('content')
<h1 class="text-2xl font-bold mb-6">Add Highlight</h1>

<form action="{{ route('highlights.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
        <label class="block font-semibold">Title</label>
        <input type="text" name="title" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Description</label>
        <textarea name="description" class="w-full border p-2 rounded" required></textarea>
    </div>

    <div>
        <label class="block font-semibold">Image</label>
        <input type="file" name="image" class="border p-2 rounded">
    </div>

    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Save</button>
</form>
@endsection
