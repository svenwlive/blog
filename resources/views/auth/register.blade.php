@extends('partials.layout')

@section('content')
<main class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Register</h1>
    @if ($errors->any())
        <div role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf
        <div><label for="name">Name</label><input class="input input-bordered w-full" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"></div>
        <div><label for="email">Email</label><input class="input input-bordered w-full" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div><label for="password">Password</label><input class="input input-bordered w-full" id="password" name="password" type="password" required autocomplete="new-password"></div>
        <div><label for="password_confirmation">Confirm password</label><input class="input input-bordered w-full" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
        <div class="flex flex-wrap items-center gap-2">
            <button class="btn btn-primary" type="submit">Register</button>
            <a class="btn btn-outline" href="{{ route('login') }}">Already have an account? Log in</a>
        </div>
    </form>
</main>
@endsection
