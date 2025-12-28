@extends('dashboard.admin')

@section('content')
<div class="container">
    <h2>Edit Membership Plan</h2>

    <form action="{{ route('admin.membership.update', $plan->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Plan Name</label>
            <input type="text" name="name" class="form-control" value="{{ $plan->name }}" required>
        </div>
        <div class="mb-3">
            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $plan->price }}" required>
        </div>
        <div class="mb-3">
            <label>Duration (days)</label>
            <input type="number" name="duration_days" class="form-control" value="{{ $plan->duration_days }}" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $plan->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Plan</button>
    </form>
</div>
@endsection
