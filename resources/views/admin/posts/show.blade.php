@extends('partials.layout')

@section('content')
<main class="max-w-3xl mx-auto p-4 space-y-4">
    <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
    <div class="whitespace-pre-wrap">{{ $post->body }}</div>
    <div class="flex gap-2">
        <a class="btn btn-primary" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
        <a class="btn" href="{{ route('admin.posts.index') }}">Tagasi</a>
    </div>
</main>
@endsection
