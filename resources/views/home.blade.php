@extends('layouts.app')

@section('content')
<div class="home-container">

    {{-- Banner --}}
    <div class="hero">
        <img src="{{ asset('images/blog-banner.jpg') }}" alt="Blog Banner">
        <div class="hero-text">
            <h1>Laravel Blog Demo</h1>
            <p>Learn • Build • Share</p>
        </div>
    </div>

    {{-- Intro --}}
    <div class="intro">
        <p>
            Welcome to a simple blog application built with Laravel.
            Read blogs, share your thoughts, and learn modern web development step by step.
        </p>
    </div>

    {{-- Actions --}}
    <div class="actions">
        <a href="{{ route('posts.index') }}" class="btn">Explore Blogs</a>

        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
        @endauth
    </div>

</div>
@endsection
