@extends('partials.layout')

@section('content')
<main class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Log in</h1>
    @if ($errors->any())
        <div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <div><label for="email">Email</label><input class="input input-bordered w-full" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
        <div><label for="password">Password</label><input class="input input-bordered w-full" id="password" name="password" type="password" required autocomplete="current-password"></div>
        <label><input type="checkbox" name="remember" value="1"> Remember me</label>
        <div class="flex flex-wrap items-center gap-2">
            <button class="btn btn-primary" type="submit">Log in</button>
            <a class="btn btn-outline" href="{{ route('register') }}">Create an account</a>
        </div>
    </form>
</main>
@endsection
