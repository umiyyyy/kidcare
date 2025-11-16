<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>

    {{-- Styles global (Bootstrap + custom) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> {{-- kalau ada --}}
    @stack('styles')
    <style>
        /* beberapa styling dasar untuk layout admin */
        body { min-height:100vh; background:#f7f8fb; }
        .sidebar { width:250px; min-height:100vh; background:#fff; border-right:1px solid #e7e7e7; }
        .content-area { padding:24px; }
        .brand { font-weight:700; color:#4f46e5; }
    </style>
</head>
<body>
    @include('layouts.admin.navbar')

    <div class="d-flex">
        @include('layouts.admin.sidebar')

        <main class="flex-fill content-area">
            @yield('content')
            @include('layouts.admin.footer')
        </main>
    </div>

    @include('layouts.admin.script')
    @stack('scripts')
</body>
</html>
