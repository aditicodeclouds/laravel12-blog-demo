@extends('layouts.app')

@section('content')
<div class="dashboard-container">

    {{-- Header --}}
    <div class="dashboard-header">
        <h2>👋 Welcome, {{ auth()->user()->name }}</h2>
        <p>Your personal dashboard</p>
    </div>

    {{-- Quick Stats --}}
    <div class="stats">
        <div class="stat-card">
            <h3>{{ $totalComments ?? 0 }}</h3>
            <p>Total Comments</p>
        </div>

        <div class="stat-card">
            <h3>{{ $rejectedComments ?? 0 }}</h3>
            <p>Rejected Comments</p>
        </div>

        <div class="stat-card">
            <h3>{{ $totalPosts ?? 0 }}</h3>
            <p>Your Blog Posts</p>
        </div>
    </div>

    {{-- Actions --}}
    <div class="dashboard-actions">
        <a href="{{ route('profile.edit') }}" class="btn">👤 My Profile</a>
        <a href="{{ route('posts.index') }}" class="btn btn-outline">📝 View Blogs</a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-admin">🛠 Admin Panel</a>
        @endif
    </div>

</div>
@endsection
