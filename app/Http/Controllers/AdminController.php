<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $admins = Admin::all(); // Fetch all admins
        return view('admins.index', compact('admins'));
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('admins.create');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'adminID' => 'required|string|max:255|unique:admins,adminID',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|string|max:15',
            'role' => 'required',
        ]);

        // 1. Create user
        $user = User::create([
            'adminID' => $request->adminID,
            'password' => Hash::make('uni10@pass'), // Default password
            'role'     => 'admin'
        ]);

        Admin::create($validated);
        return redirect()->route('admins.index')->with('success', 'Admin created successfully.');
    }

    // Display the specified resource
    public function show(Admin $admin)
    {
        return view('admins.show', compact('admin'));
    }

    // Show the form for editing the specified resource
    public function edit(Admin $admin)
    {
        return view('admins.edit', compact('admin'));
    }

    // Update the specified resource in storage
    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'adminID' => 'required|string|max:255|unique:admins,adminID,' . $admin->id,
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'phone' => 'required|string|max:15',
        ]);

        $admin->update($validated);
        return redirect()->route('admins.index')->with('success', 'Admin updated successfully.');
    }

    // Remove the specified resource from storage
    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->route('admins.index')->with('success', 'Admin deleted successfully.');
    }
}
