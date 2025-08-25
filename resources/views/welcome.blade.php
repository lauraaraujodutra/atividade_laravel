<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Link do bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/geral.css') }}">
    <title>Aula de Laravel</title>
    <!-- link favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.png') }}">

    <!-- Estilo interno -->
    <style>
        :root {
            --verde-claro: #e6f4ea;
            --verde-escuro: #2e7d32;
            --vinho: #7b1f3a;
            --vinho-hover: #5a172b;
        }

        body {
            background-color: var(--verde-claro);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
        }

        .principal {
            background-color: #fff;
            border-left: 8px solid var(--verde-escuro);
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: var(--vinho);
            font-weight: bold;
        }

        .btn-success {
            background-color: var(--verde-escuro);
            border: none;
        }

        .btn-success:hover {
            background-color: #1b5e20;
        }

        .btn-primary {
            background-color: var(--vinho);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--vinho-hover);
        }

        a.btn {
            margin-left: 10px;
        }
    </style>
</head>

<body>
    <div class="principal rounded-5 p-5 d-flex align-items-center justify-content-between">
        <h1>Cadastro Laravel</h1>
        <a href="{{ route('users.create')}}" class="link btn btn-success p-2 mt-2 z-1">Cadastro</a>
        <a href="{{ route('users.index') }}" class="btn btn-primary">Ver Usuários</a>
    </div>
</body>

</html>