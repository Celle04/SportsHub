<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::paginate(10);
        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'club'         => 'required|string|max:255',
            'year_section' => 'required|string|max:255',
            'joined'       => 'required|digits:4|integer', // year only
            'avatar'       => 'nullable|image',
        ]);

        $avatar = null;
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar')->store('avatars', 'public');
        }

        // Convert year to full date (Jan 1 of that year)
        $joinedDate = $request->joined . '-01-01';

        Participant::create([
            'name'         => $request->name,
            'club'         => $request->club,
            'year_section' => $request->year_section,
            'joined'       => $joinedDate,
            'avatar'       => $avatar,
        ]);

        return redirect()->route('participants.index')
                         ->with('success', 'Participant created successfully.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $request->validate([
            'name'         => 'required|string',
            'club'         => 'required|string',
            'year_section' => 'required|string',
            'joined'       => 'required|digits:4|integer',
            'avatar'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $avatar = $participant->avatar;
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $joinedDate = $request->joined . '-01-01'; // year → full date

        $participant->update([
            'name'         => $request->name,
            'club'         => $request->club,
            'year_section' => $request->year_section,
            'joined'       => $joinedDate,
            'avatar'       => $avatar,
        ]);

        return redirect()->route('participants.index')
                         ->with('success', 'Participant updated successfully.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')
                         ->with('success', 'Participant deleted successfully.');
    }
}
