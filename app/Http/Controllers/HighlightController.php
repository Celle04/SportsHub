<?php

namespace App\Http\Controllers;

use App\Models\Highlight;
use Illuminate\Http\Request;

class HighlightController extends Controller
{
    // Show create form
    public function create()
    {
        return view('highlights.create');
    }

    // Store new highlight
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['img'] = $request->file('image')->store('highlights', 'public');
        }

        Highlight::create([
            'name' => $data['name'],
            'title' => $data['title'],
            'img' => $data['img'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Highlight added!');
    }

    // Show edit form
    public function edit(Highlight $highlight)
    {
        return view('highlights.edit', compact('highlight'));
    }

    // Update highlight
    public function update(Request $request, Highlight $highlight)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['img'] = $request->file('image')->store('highlights', 'public');
        }

        $highlight->update([
            'name' => $data['name'],
            'title' => $data['title'],
            'img' => $data['img'] ?? $highlight->img,
        ]);

        return redirect()->route('dashboard')->with('success', 'Highlight updated!');
    }

    // Delete highlight
    public function destroy(Highlight $highlight)
    {
        $highlight->delete();
        return back()->with('success', 'Highlight deleted!');
    }
}
