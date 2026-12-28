
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Campus Preloved')</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')
</head>
<body>
    <header class="admin-header">
        <a href="{{ route('admin.dashboard') }}" class="admin-logo">
            Campus Preloved
        </a>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users.index') }}">Pengguna</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </header>

    <main class="admin-main">
        @yield('content')
    </main>

    <footer class="footer">
        <p>© 2026 Campus Preloved. Administrator Panel.</p>
    </footer>
</body>
</html>
