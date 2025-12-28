@extends('dashboard.admin')

@section('content')
<div class="container">
    <h2>Add New Membership Plan</h2>
    <form action="{{ route('admin.membership.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Duration (days)</label>
            <input type="number" name="duration_days" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Create Plan</button>
    </form>
</div>
@endsection
