<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { width: 220px; position: fixed; height: 100%; background: #343a40; color: #fff; }
        .sidebar a { color: #fff; display: block; padding: 10px 20px; text-decoration: none; }
        .sidebar a:hover { background: #495057; }
        .content { margin-left: 220px; padding: 20px; }
        .card { box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center py-3">Member Panel</h4>
    <a href="{{ route('member.dashboard') }}">Dashboard</a>
    <a href="{{ route('member.profile.edit') }}">Edit Profile</a>

    <form action="{{ route('logout') }}" method="POST" class="px-3 mt-4">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
