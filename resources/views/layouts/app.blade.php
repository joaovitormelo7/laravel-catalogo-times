<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Times</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
    <header>
        <h1>Catálogo de Times Brasileiros</h1>
        <nav>
            <a href="{{ route('teams.index') }}">Times</a>
            <a href="{{ route('teams.create') }}">Cadastrar time</a>
        </nav>
    </header>

    <main>
        @if(session('success'))
            <div style="background:#d1fae5; color:#065f46; padding:8px; margin-bottom:10px; border-radius:4px; font-weight:500;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
