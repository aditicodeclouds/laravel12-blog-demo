@extends('admin.layout')

@section('content')
    <h1>Dashboard</h1>

    <div class="card">
        <h3>Welcome, {{ auth()->user()->name }}</h3>
        <p>You are logged in as <strong>Admin</strong>.</p>
    </div>

    <div class="card">
        <p>Total Posts: {{ \App\Models\Post::count() }}</p>
        <p>Total Comments: {{ \App\Models\Comment::count() }}</p>
        <p>Total Users: {{ \App\Models\User::count() }}</p>
    </div>
@endsection
