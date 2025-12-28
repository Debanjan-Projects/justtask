<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            width: 220px;
            position: fixed;
            height: 100%;
            background: #343a40;
            color: #fff;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover { background: #495057; }
        .content { margin-left: 220px; padding: 20px; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center py-3">Admin Panel</h4>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.users') }}">Manage Users</a>
    <a href="{{ route('admin.membership') }}">Membership Plans</a>
    <a href="{{ route('admin.profile') }}">My Profile</a>

    <form action="{{ route('logout') }}" method="POST" class="px-3 mt-4">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<!-- Page Content -->
<div class="content">
    @yield('content')
</div>

</body>
</html>
