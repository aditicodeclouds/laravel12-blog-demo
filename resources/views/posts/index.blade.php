@extends('layouts.app')

@section('content')
<div class="blog-list-container">

    <h2 class="page-title">📚 Latest Blogs</h2>

    <div id="post-list" class="post-grid">
        @foreach($posts as $post)
            <div class="post-card">
                <a href="{{ route('posts.show', $post) }}">
                    @if($post->image)
                        <img src="{{ asset('storage/'.$post->image) }}" alt="">
                    @endif

                    <div class="post-content">
                        <h3>{{ $post->title }}</h3>

                        <p>
                            {{ Str::limit(strip_tags($post->content), 120) }}
                        </p>

                        <span class="meta">
                            {{ $post->created_at->format('d M Y') }}
                        </span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div id="pagination">
        {{ $posts->links() }}
    </div>

</div>
@endsection
