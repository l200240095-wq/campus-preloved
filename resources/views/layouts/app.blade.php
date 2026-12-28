<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Campus Preloved')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="@hasSection('polos') polos @endif">
    @unless (View::hasSection('polos'))
        @include('components.navbar')
    @endunless

    <main>
        @if (session('success'))
            <div class="container alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    @unless (View::hasSection('polos'))
        @include('components.footer')
    @endunless
</body>
</html>