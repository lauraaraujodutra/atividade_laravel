<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link do bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/geral.css') }}">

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

        form {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
            border-left: 10px solid var(--verde-escuro);
        }

        h1 {
            color: var(--vinho);
            font-weight: bold;
            margin-bottom: 2rem;
        }

        label {
            font-weight: 500;
        }

        .form-control:focus {
            border-color: var(--verde-escuro);
            box-shadow: 0 0 0 0.2rem rgba(46, 125, 50, 0.25);
        }

        .btn-primary {
            background-color: var(--verde-escuro);
            border: none;
        }

        .btn-primary:hover {
            background-color: #1b5e20;
        }

        .btn-danger {
            background-color: var(--vinho);
            border: none;
        }

        .btn-danger:hover {
            background-color: var(--vinho-hover);
        }
    </style>
    <title>Aula Laravel</title>
</head>

<body>
    <form action="{{ route('users.store')}}" method="POST" class="mt-5 rounded-5 px-4 py-3">
        @csrf
        <h1 class="text-center">Cadastrar Usuários</h1>
        <label for="name" class="form-label mt-4">Nome:</label>
        <input type="text" id="name" name="name" placeholder="Digite o seu nome" value="{{ old ('name')}}" class="form-control p-1" required>
        <br><br>

        <label for="email" class="form-label">E-mail:</label>
        <input type="email" id="email" name="email" placeholder="Digite o seu e-mail" value="{{ old ('email')}}" class="form-control p-1" required>
        <br><br>
        <label for="password" class="form-label">Senha:</label>
        <input type="password" id="password" name="password" placeholder="Digite a sua senha" value="{{ old ('password')}}" class="form-control p-1 " required>
        <br><br>

        <div class="botoes d-flex justify-content-between w-100">
            <button type="submit" class="btn btn-primary">Cadastrar</button>
            <a href="{{ route('welcome') }}" class="btn btn-danger">Voltar</a>
        </div>
    </form>
</body>

</html>