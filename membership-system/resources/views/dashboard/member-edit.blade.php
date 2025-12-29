@extends('layouts.member') <!-- তুমি member dashboard এর layout ব্যবহার করতে পারো -->

@section('content')
<div class="container mt-4">
    <h3>Edit Profile</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('member.profile.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" required>
        </div>
        <div class="mb-3">
            <label>Password (leave blank if no change)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button class="btn btn-primary">Update Profile</button>
        <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
