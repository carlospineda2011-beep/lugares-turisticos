<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lugares Turísticos de El Salvador</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('lugares.index') }}">Lugares Turísticos de El Salvador</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>