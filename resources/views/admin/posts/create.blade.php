@extends('admin.layout')

@section('content')
<div class="container">

    <div class="card">
        <h2>➕ Create New Post</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.posts.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Title</label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content"
                          required>{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image">
            </div>

            <button type="submit" class="btn btn-primary">
                ✅ Save Post
            </button>
        </form>
    </div>

</div>
@endsection
