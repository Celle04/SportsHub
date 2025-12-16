<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::paginate(10);
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'sport'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'coach_manager' => 'nullable|string|max:255',
            'trainer'       => 'nullable|string|max:255',
            'contact_number'=> 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('teams', 'public');
        }

        Team::create(array_merge($request->all(), ['image' => $imagePath]));

        return redirect()->route('teams.index')->with('success', 'Team created successfully.');
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'sport'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'coach_manager' => 'nullable|string|max:255',
            'trainer'       => 'nullable|string|max:255',
            'contact_number'=> 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $team->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('teams', 'public');
        }

        $team->update(array_merge($request->all(), ['image' => $imagePath]));

        return redirect()->route('teams.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team deleted successfully.');
    }
}
