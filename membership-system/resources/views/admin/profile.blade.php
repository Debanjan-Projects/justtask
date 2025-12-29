@extends('dashboard.admin')

@section('content')
<div class="container">
    <h2>Admin Profile</h2>

    <form action="{{ route('admin.updateProfile') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $admin->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $admin->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ $admin->phone }}" class="form-control">
        </div>

        <button class="btn btn-success">Update Profile</button>
    </form>

    <hr>

    <form action="{{ route('admin.changePassword') }}" method="POST">
        @csrf
        <input type="password" name="current_password" placeholder="Current Password" class="form-control mb-2">
        <input type="password" name="new_password" placeholder="New Password" class="form-control mb-2">
        <input type="password" name="new_password_confirmation" placeholder="Confirm Password" class="form-control mb-2">
        <button class="btn btn-primary">Change Password</button>
    </form>
</div>
@endsection
