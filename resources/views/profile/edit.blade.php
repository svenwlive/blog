@extends('partials.layout')

@section('content')
<main class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit profile</h1>
    @if (session('status'))<div role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())
        <div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('PATCH')
        <div><label for="name">Name</label><input class="input input-bordered w-full" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"></div>
        <div><label for="email">Email</label><input class="input input-bordered w-full" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email"></div>
        <button class="btn btn-primary" type="submit">Save</button>
    </form>
    <a href="{{ route('dashboard') }}">Dashboard</a>
</main>
@endsection
