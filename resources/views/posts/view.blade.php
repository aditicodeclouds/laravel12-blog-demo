@extends('layouts.app')

@section('content')
<div class="blog-view-container">

    {{-- BLOG --}}
    <article class="blog-card">
        <h1 class="blog-title">{{ $post->title }}</h1>

        <div class="blog-meta">
            Published on {{ $post->created_at->format('d M Y') }}
        </div>

        @if($post->image)
            <img src="{{ asset('storage/'.$post->image) }}" class="blog-image">
        @endif

        <div class="blog-body">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>

    {{-- COMMENT FORM --}}
    @auth
    <div class="comment-form-card">
        <h3>💬 Leave a Comment</h3>

        <form method="POST" action="{{ route('comments.store', $post) }}">
            @csrf

            <textarea name="comment"
                      rows="4"
                      placeholder="Write your comment..."
                      required></textarea>

            <button type="submit">Post Comment</button>
        </form>
    </div>
    @else
        <p class="login-note">
            <a href="{{ route('login') }}">Login</a> to write a comment.
        </p>
    @endauth

    {{-- COMMENTS --}}
    <div class="comments-section">
        <h3>🗨 Comments ({{ $post->approvedComments->count() }})</h3>

        @foreach($post->comments as $comment)

            @php
                $isOwner = auth()->check() && auth()->id() === $comment->user_id;
            @endphp

            {{-- APPROVED (VISIBLE TO ALL) --}}
            @if($comment->status === 'approved')
                <div class="comment approved" x-data="{ edit:false }">

                    <div class="comment-header">
                        <strong>{{ $comment->user->name }}</strong>
                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                    </div>

                    {{-- VIEW --}}
                    <p x-show="!edit">{{ $comment->comment }}</p>

                    {{-- EDIT (OWNER ONLY) --}}
                    @if($isOwner)
                        <form x-show="edit"
                            method="POST"
                            action="{{ route('comments.update', $comment) }}">
                            @csrf
                            @method('PATCH')

                            <textarea name="comment" rows="3" required>{{ $comment->comment }}</textarea>

                            <button type="submit">💾 Update</button>
                            <button type="button" @click="edit=false">❌ Cancel</button>
                        </form>

                        <button class="edit-btn" @click="edit=true">
                            ✏ Edit Comment
                        </button>
                    @endif
                </div>
            @endif

            {{-- PENDING / REJECTED (ONLY OWNER) --}}
            @if($isOwner && in_array($comment->status, ['pending','rejected']))
                <div class="comment rejected" x-data="{ edit:false }">

                    <div class="comment-header">
                        <strong>{{ $comment->user->name }}</strong>
                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                    </div>

                    {{-- VIEW --}}
                    <p x-show="!edit">{{ $comment->comment }}</p>

                    {{-- EDIT --}}
                    <form x-show="edit"
                        method="POST"
                        action="{{ route('comments.update', $comment) }}">
                        @csrf
                        @method('PATCH')

                        <textarea name="comment" rows="3" required>{{ $comment->comment }}</textarea>

                        <button type="submit">💾 Update</button>
                        <button type="button" @click="edit=false">❌ Cancel</button>
                    </form>

                    <button class="edit-btn" @click="edit=true">
                        ✏ Edit Comment
                    </button>

                    @if($comment->status === 'rejected')
                        <small class="rejected-note">
                            ⚠ Rejected by admin — editing will resubmit for approval
                        </small>
                    @else
                        <small class="pending-note">
                            ⏳ Pending approval
                        </small>
                    @endif
                </div>
            @endif

        @endforeach
    </div>


</div>
@endsection
