<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Membership;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // ===================== DASHBOARD =====================
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('dashboard.admin', compact('totalUsers', 'totalMembers', 'activeMemberships'));
    }

    // ===================== USERS MANAGEMENT =====================
    public function users()
    {
        $users = User::latest()->get();

        // Dashboard stats
        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.users', compact('users', 'totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function createUser()
    {
        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.create-user', compact('totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:users',
            'role' => 'required|in:admin,member',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'email_verified' => true,
            'phone_verified' => true,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);

        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.edit-user', compact('user', 'totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$id",
            'phone' => "required|unique:users,phone,$id",
            'role' => 'required|in:admin,member',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'role'));

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    public function deleteUser($id)
    {
        if (Auth::id() == $id) {
            return back()->withErrors(['error' => 'You cannot delete your own account']);
        }

        User::findOrFail($id)->delete();
        return back()->with('success', 'User deleted successfully!');
    }

    // ===================== MEMBERSHIP PLANS =====================
    public function membershipPlans()
    {
        $plans = Membership::latest()->get();

        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.membership-plans', compact('plans', 'totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function createPlan()
    {
        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.create-plan', compact('totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Membership::create($request->only('name', 'price', 'duration_days', 'description'));

        return redirect()->route('admin.membership')->with('success', 'Membership plan created!');
    }

    public function editPlan($id)
    {
        $plan = Membership::findOrFail($id);

        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.edit-plan', compact('plan', 'totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function updatePlan(Request $request, $id)
    {
        $plan = Membership::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $plan->update($request->only('name', 'price', 'duration_days', 'description'));

        return redirect()->route('admin.membership')->with('success', 'Membership plan updated!');
    }

    public function deletePlan($id)
    {
        Membership::findOrFail($id)->delete();
        return back()->with('success', 'Membership plan deleted!');
    }

    // ===================== ADMIN PROFILE =====================
    public function profile()
    {
        $admin = Auth::user();

        $totalUsers = User::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeMemberships = Membership::count();

        return view('admin.profile', compact('admin', 'totalUsers', 'totalMembers', 'activeMemberships'));
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$admin->id",
            'phone' => "required|unique:users,phone,$admin->id",
        ]);

        $admin->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Incorrect current password']);
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
}
