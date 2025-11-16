<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'User') - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @include('layouts.user.style') {{-- optional custom CSS --}}
    @stack('styles')
</head>
<body>
    @include('layouts.user.navbar')

    <div class="container py-4">
        @yield('content')
    </div>

    @include('layouts.user.footer')
    @include('layouts.user.script')
    @stack('scripts')
</body>
</html>
