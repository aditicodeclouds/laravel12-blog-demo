@extends('admin.layout')

@section('content')
<div class="container">

    <div class="card">
        <h2>👤 Admin Profile</h2>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <ul style="color:red">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}">
            </div>

            <button class="btn btn-primary">Update Profile</button>
        </form>
    </div>

    <div class="card">
        <h3>🔐 Change Password</h3>

        <form method="POST" action="{{ route('admin.profile.password.update') }}">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password">
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password">
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation">
            </div>

            <button class="btn btn-primary">Update Password</button>
        </form>
    </div>

</div>
@endsection
