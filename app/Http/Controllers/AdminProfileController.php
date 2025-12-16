<?php

namespace App\Http\Controllers;

use App\Models\AdminProfile;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function index()
    {
        $profiles = AdminProfile::paginate(10);
        return view('admin_profile.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin_profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'school_email' => 'required|email|unique:admin_profiles',
            'school_id' => 'required|unique:admin_profiles',
            'contact_info' => 'nullable',
        ]);

        AdminProfile::create($request->all());

        return redirect()->route('admin_profile.index')
            ->with('success', 'Admin profile added successfully.');
    }

    public function edit(AdminProfile $adminProfile)
    {
        return view('admin_profile.edit', compact('adminProfile'));
    }

    public function update(Request $request, AdminProfile $adminProfile)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'school_email' => 'required|email|unique:admin_profiles,school_email,' . $adminProfile->id,
            'school_id' => 'required|unique:admin_profiles,school_id,' . $adminProfile->id,
            'contact_info' => 'nullable',
        ]);

        $adminProfile->update($request->all());

        return redirect()->route('admin_profile.index')
            ->with('success', 'Profile updated successfully.');
    }


    public function destroy(AdminProfile $adminProfile)
    {
        $adminProfile->delete();
        return redirect()->route('admin_profile.index')
            ->with('success', 'Profile deleted successfully.');
    }
}

