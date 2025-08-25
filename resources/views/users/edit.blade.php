<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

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

    .container {
      max-width: 600px;
      background-color: #fff;
      padding: 2rem;
      border-left: 8px solid var(--verde-escuro);
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
      border-radius: 10px;
    }

    h1 {
      color: var(--vinho);
      font-weight: bold;
      margin-bottom: 1.5rem;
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

    .btn-secondary {
      background-color: var(--vinho);
      border: none;
    }

    .btn-secondary:hover {
      background-color: var(--vinho-hover);
    }

    .alert-danger {
      background-color: #fdecea;
      color: #b71c1c;
      border-left: 5px solid #b71c1c;
    }
  </style>

</head>
<body>
  <div class="container mt-5">
    <h1>Editar Usuário</h1>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="mt-3">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="name" class="form-label">Nome:</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail:</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Senha (deixe em branco para não alterar):</label>
        <input type="password" id="password" name="password" class="form-control" />
      </div>

      <button type="submit" class="btn btn-primary">Salvar Alterações</button>
      <a href="{{ route('users.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
  </div>
</body>
</html>