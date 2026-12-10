@extends('partials.layout')

@section('content')
<main class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}.</p>
    <div class="flex flex-wrap items-center gap-2 mt-4">
        <a class="btn btn-outline" href="{{ route('profile.edit') }}">Edit profile</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-primary" type="submit">Log out</button>
        </form>
    </div>
</main>
@endsection
