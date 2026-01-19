@extends('admin.layout')

@section('content')

<h2>📚 Blog Posts</h2>

<a href="{{ route('admin.posts.create') }}" class="btn-create">
    ➕ Create New Post
</a>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

<form method="GET">
    <input type="text" name="search" placeholder="Search title..."
           value="{{ request('search') }}">
    <button type="submit">🔍 Search</button>
</form>

<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Title</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>

                <td>
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="thumb">
                    @else
                        —
                    @endif
                </td>

                <td>{{ $post->title }}
                    <span class="badge">
                        💬 {{ $post->comments_count }}
                    </span>
                </td>

                <td>{{ $post->created_at->format('d M Y') }}</td>

                <td class="actions">
                    <a href="{{ route('admin.posts.show', $post) }}" class="view">
                        👁 View
                    </a>

                    <a href="{{ route('admin.posts.edit', $post) }}" class="edit">✏ Edit</a>

                    <form action="{{ route('admin.posts.destroy', $post) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this post?')"
                          style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="delete">🗑 Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No posts found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
{{ $posts->links() }}

@endsection
