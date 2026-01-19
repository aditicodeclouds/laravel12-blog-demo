@extends('admin.layout')

@section('content')

<h2>📄 {{ $post->title }}</h2>

<p>{{ $post->content }}</p>

@if($post->image)
    <img src="{{ asset('storage/'.$post->image) }}" width="300">
@endif

<hr>

<h3>💬 Comments ({{ $post->comments->count() }})</h3>

<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Comment</th>
            <th>Status</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($post->comments as $comment)
            <tr>
                <td>{{ $comment->id }}</td>

                <td>
                    {{ $comment->user->name }} <br>
                    <small>{{ $comment->user->email }}</small>
                </td>

                <td>{{ $comment->comment }}</td>

                <td>
                    @if($comment->status === 'pending')
                        <span class="badge badge-primary">Pending</span>
                    @elseif($comment->status === 'approved')
                        <span class="badge badge-success">Approved</span>
                    @else
                        <span class="badge badge-danger">Rejected</span>
                    @endif
                </td>

                <td>{{ $comment->created_at->format('d M Y') }}</td>

                <td>
                    @if($comment->status === 'pending')
                        <form method="POST"
                              action="{{ route('admin.comments.approve', $comment) }}">
                            @csrf
                            <button class="btn-success">Approve</button>
                        </form>
                        <form method="POST"
                              action="{{ route('admin.comments.reject', $comment) }}">
                            @csrf
                            <button class="btn-danger">Reject</button>
                        </form>
                    @elseif($comment->status === 'rejected')
                        <form method="POST"
                              action="{{ route('admin.comments.approve', $comment) }}">
                            @csrf
                            <button class="btn-success">Approve</button>
                        </form>
                    @else
                        <form method="POST"
                              action="{{ route('admin.comments.reject', $comment) }}">
                            @csrf
                            <button class="btn-danger">Reject</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No comments found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
