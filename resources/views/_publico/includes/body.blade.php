<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Central de Dúvidas - @yield('title')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS GLOBAL -->
    <style>
        body {
            background-color: #FAFAFA;
            color: #1C1917;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }
    </style>

    @stack('styles')

</head>

<body>

    @include('_publico.includes.menu')

    @yield('conteudo')

    @include('_publico.includes.footer')

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPTS GLOBAIS -->
    @stack('scripts')

</body>
</html>