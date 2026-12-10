@extends('partials.layout')

@section('content')
<main class="max-w-3xl mx-auto p-4 space-y-4">
    <h1 class="text-3xl font-bold">Muuda postitust</h1>
    <form method="POST" action="{{ route('admin.posts.update', $post) }}">
        @csrf
        @method('PUT')
        @include('admin.posts._form')
    </form>
</main>
@endsection
