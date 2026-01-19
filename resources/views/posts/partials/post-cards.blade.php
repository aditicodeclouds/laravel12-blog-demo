@foreach($posts as $post)
    <div class="post-card">
        <a href="{{ route('posts.show', $post) }}">
            @if($post->image)
                <img src="{{ asset('storage/'.$post->image) }}">
            @endif

            <div class="post-content">
                <h3>{{ $post->title }}</h3>
                <p>{{ Str::limit(strip_tags($post->content), 120) }}</p>
                <span class="meta">{{ $post->created_at->format('d M Y') }}</span>
            </div>
        </a>
    </div>
@endforeach
