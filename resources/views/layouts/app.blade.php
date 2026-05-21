<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', config('app.name'))</title>

    
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

    @stack('styles')
</head>
<body>

    {{--Page header--}}
    <header class="site-header">
        <div class="header-inner">
            <span class="site-title">{{ config('app.name') }}</span>
        </div>
    </header>

    {{--Main content--}}
    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @yield('dialog')

    {{-- ── jQuery (CDN) ─────────────────────────────────────────────── --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
            crossorigin="anonymous"></script>

    @stack('scripts')
</body>
</html>
