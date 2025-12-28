@extends('layouts.admin')

@section('content')
<h2>Dashboard Overview</h2>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-center p-3">
            <h5>Total Users</h5>
            <h3>{{ $totalUsers }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center p-3">
            <h5>Total Members</h5>
            <h3>{{ $totalMembers }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center p-3">
            <h5>Active Memberships</h5>
            <h3>{{ $activeMemberships }}</h3>
        </div>
    </div>
</div>

<div class="mt-5">
    <h4>Quick Actions</h4>
    <a href="{{ route('admin.users') }}" class="btn btn-primary me-2">Manage Users</a>
    <a href="{{ route('admin.membership') }}" class="btn btn-success">Manage Plans</a>
</div>
@endsection
