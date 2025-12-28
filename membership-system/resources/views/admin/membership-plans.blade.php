@extends('dashboard.admin')

@section('content')
<div class="container">
    <h2>Membership Plans</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.membership.create') }}" class="btn btn-primary mb-3">Add New Plan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price ($)</th>
                <th>Duration (days)</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($plans as $plan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $plan->name }}</td>
                <td>{{ $plan->price }}</td>
                <td>{{ $plan->duration_days }}</td>
                <td>{{ $plan->description }}</td>
                <td>
                    <a href="{{ route('admin.membership.edit', $plan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.membership.delete', $plan->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?');" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
