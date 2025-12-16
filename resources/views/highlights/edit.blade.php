@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Edit Highlight</h1>

<form action="{{ route('highlights.update', $highlight->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1 font-medium">Title</label>
        <input type="text" name="title" value="{{ $highlight->title }}" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Description</label>
        <input type="text" name="description" value="{{ $highlight->description }}" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Image</label>
        <input type="file" name="image" class="w-full">
    </div>

    @if($highlight->image)
        <img src="{{ asset('storage/' . $highlight->image) }}" class="w-32 rounded">
    @endif

    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Update</button>
</form>
@endsection
