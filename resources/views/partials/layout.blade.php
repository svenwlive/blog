<!DOCTYPE html>
<html lang="en" data-theme="cyberpunk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.nav')
    <div class="container mx-auto">
        @if (session('status'))
            <div role="alert" class="alert alert-success my-4">{{ session('status') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
