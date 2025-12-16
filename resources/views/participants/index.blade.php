@extends('layouts.app')

@section('title', 'Participants')

@section('content')

<div class="p-6">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Participants</h1>

        <a href="{{ route('participants.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
            <i data-lucide="plus" class="w-5 h-5 inline-block mr-1"></i>
            Add Participant
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full table-auto">
            <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                <tr>
                    <th class="p-3 text-left">Avatar</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Club</th>
                    <th class="p-3 text-left">Year & Section</th>
                    <th class="p-3 text-left">Joined</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">
                @forelse($participants as $p)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3">
                        @if($p->avatar)
                            <img src="{{ asset('storage/'.$p->avatar) }}" class="h-10 w-10 rounded-full shadow-sm">
                        @else
                            <div class="h-10 w-10 rounded-full bg-gray-300"></div>
                        @endif
                    </td>

                    <td class="p-3 font-medium">{{ $p->name }}</td>
                    <td class="p-3">{{ $p->club }}</td>
                    <td class="p-3">{{ $p->year_section }}</td>
                    <td class="p-3">{{ $p->joined }}</td>

                    <td class="p-3 text-center">
                        <a href="{{ route('participants.edit', $p->id) }}" class="text-green-600 hover:text-green-800 mr-3">
                            Edit
                        </a>

                        <form action="{{ route('participants.destroy', $p->id) }}"
                              method="POST" class="inline-block"
                              onsubmit="return confirm('Delete this participant?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-6 text-gray-500">
                        No participants found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $participants->links() }}
    </div>

</div>

@endsection
