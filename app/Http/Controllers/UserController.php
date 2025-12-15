<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,student,staff',
            'phone' => 'required|string',
            'gender' => 'required|in:L,P',

            // Conditional validation based on role
            'staffID' => 'required_if:role,staff|unique:staff,staffID',
            'studentID' => 'required_if:role,student|unique:students,studentID',
        ]);

        // Create the user first
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'gender' => $request->gender,
        ]);

        // Create the corresponding staff or student record
        if ($request->role === 'staff') {
            $staff = Staff::create([
                'name' => $request->name,
                'staffID' => $request->staffID,
                'email' => $request->email,
                'phone' => $request->phone,
                'user_id' => $user->id,
            ]);
        } else {
            $student = Student::create([
                'name' => $request->name,
                'studentID' => $request->studentID,
                'email' => $request->email,
                'phone' => $request->phone,
                'user_id' => $user->id,
                'gender' => $request->gender,
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    public function showChangePasswordForm()
    {
        return view('users.change-password'); // This matches your Blade file
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }
    public function edit()
    {
        $user = Auth::user();
        return view('users.edit-profile', compact('user'));
    }
    public function update(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $user = Auth::user();

        if ($user->student) {
            $user->student->phone = $request->phone;
            $user->student->save();
        } elseif ($user->staff) {
            $user->staff->phone = $request->phone;
            $user->staff->save();
        } else {
            return back()->withErrors(['phone' => 'User type unknown (not student/staff)']);
        }

        return back()->with('success', 'Phone number updated successfully.');
    }

}
