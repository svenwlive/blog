@extends('partials.layout')

@section('content')
<main class="p-4 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Posts</h1>
        <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">New post</a>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th>ID</th><th>Title</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->created_at?->format('Y-m-d H:i') }}</td>
                    <td><div class="flex flex-wrap gap-2">
                        <a class="btn btn-sm" href="{{ route('admin.posts.show', $post) }}">View</a>
                        <a class="btn btn-sm" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-error btn-sm" type="submit">Delete</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="4">There are no posts yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $posts->links() }}
</main>
@endsection
