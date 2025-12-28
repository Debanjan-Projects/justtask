<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Membership;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        // Extra safety (even if middleware exists)
        $this->middleware('admin');
    }

    // ===================== DASHBOARD =====================
    public function dashboard()
    {
        return view('dashboard.admin', [
            'totalUsers' => User::count(),
            'totalMembers' => User::where('role', 'member')->count(),
            'activeMemberships' => Membership::count(),
        ]);
    }

    // ===================== USERS MANAGEMENT =====================

    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        return view('admin.create-user');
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
        return view('admin.edit-user', compact('user'));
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
        return view('admin.membership-plans', compact('plans'));
    }

    public function createPlan()
    {
        return view('admin.create-plan');
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Membership::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.membership')->with('success', 'Membership plan created!');
    }

    public function editPlan($id)
    {
        $plan = Membership::findOrFail($id);
        return view('admin.edit-plan', compact('plan'));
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
        return view('admin.profile', ['admin' => Auth::user()]);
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
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $admin = Auth::user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Incorrect current password']);
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
}
