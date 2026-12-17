<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'To Do List')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-1">
    <nav class="navbar bg-inverse">
        <div class="container" style="max-width: 760px;">
            <a class="navbar-brand fg-white" href="{{ route('tasks.index') }}">Task Management</a>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-3 mb-0">
                    @csrf
                    <span class="navbar-text small fg-white">{{ auth()->user()->name }}</span>
                    <button type="submit" class="btn btn-outline theme-secondary btn-sm fg-white">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="container py-4" style="max-width: 760px;">
        @if (session('success'))
            <div class="alert theme-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
