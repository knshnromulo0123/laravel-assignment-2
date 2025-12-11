<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; padding: 1rem; }
        header { margin-bottom: 1rem; }
        a { color: #1a73e8; text-decoration: none; }
    </style>
</head>
<body>
    <header>
        <a href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
