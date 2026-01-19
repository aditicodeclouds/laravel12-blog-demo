<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .sidebar {
            width: 220px;
            background: #1f2937;
            color: #fff;
            height: 100vh;
            position: fixed;
            padding: 20px;
        }

        .sidebar h2 {
            color: #38bdf8;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            margin-bottom: 15px;
        }

        .sidebar a:hover {
            color: #fff;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        .admin-table th,
        .admin-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .admin-table th {
            background: #2c3e50;
            color: white;
        }

        .thumb {
            width: 60px;
            height: auto;
            border-radius: 4px;
        }

        .actions a,
        .actions button {
            margin-right: 6px;
            border: none;
            background: none;
            cursor: pointer;
            font-weight: bold;
        }

        .actions .edit {
            color: #3490dc;
        }

        .actions .delete {
            color: #e3342f;
        }

        .btn-create {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 14px;
            background: #38c172;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .success {
            color: #38c172;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.posts.index') }}">View Blog</a>
    <a href="{{ route('admin.posts.create') }}">Create Post</a>
    <a href="{{ route('admin.profile.edit') }}">My Profile</a>


    <hr style="border-color:#374151">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="background:none;border:none;color:#f87171;cursor:pointer;">
            Logout
        </button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
