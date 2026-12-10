@extends('partials.layout')
@section('content')
    <article class="card bg-base-100 shadow-sm my-4">
        <div class="card-body">
            <h1 class="card-title">{{ $post->title }}</h1>
            <p class="whitespace-pre-wrap">{{ $post->body }}</p>
            <div class="card-actions">
                <a class="btn btn-ghost" href="{{ route('home') }}">Back to posts</a>
            </div>
        </div>
    </article>
@endsection
