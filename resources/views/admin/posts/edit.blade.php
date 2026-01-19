@extends('admin.layout')

@section('content')
<div class="container">

    <div class="card">
        <h2>✏ Edit Post</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.posts.update', $post) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Title</label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $post->title) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content"
                          required>{{ old('content', $post->content) }}</textarea>
            </div>

            <div class="form-group">
                <label>Current Image</label>

                @if($post->image)
                    <div>
                        <img src="{{ asset('storage/' . $post->image) }}"
                             style="max-width: 150px; border-radius: 4px;">
                    </div>
                @else
                    <p>No image uploaded</p>
                @endif
            </div>

            <div class="form-group">
                <label>Change Image</label>
                <input type="file" name="image">
            </div>

            <button type="submit" class="btn btn-primary">
                💾 Update Post
            </button>
        </form>
    </div>

</div>
@endsection
