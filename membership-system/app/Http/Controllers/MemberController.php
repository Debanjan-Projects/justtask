<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class MemberController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $totalUsers = User::count();
        return view('dashboard.member', compact('user', 'totalUsers'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('dashboard.member-edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$user->id",
            'phone' => "required|unique:users,phone,$user->id",
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('member.dashboard')->with('success', 'Profile updated successfully!');
    }
}
