<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Posyandu Sehat')</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Font: Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Global Font Setup --}}
    <style>
        * {
            font-family: "Poppins", sans-serif !important;
        }

        input:disabled,
        textarea:disabled,
        select:disabled {
            opacity: 1 !important;
            color: #111 !important;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- Sidebar / Navbar berdasarkan role --}}
    @if(auth()->check() && auth()->user()->role === 'kader')
        @include('sidebar')
    @else
        @include('layouts.navbar1')
    @endif

    {{-- Konten Utama --}}
    <main class="ml-60 p-6 pt-24">
        @yield('content')
    </main>

    {{-- Script Tambahan --}}
    @stack('scripts')

</body>
</html>
