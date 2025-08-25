<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Usuários</title>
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

    h1 {
      color: var(--vinho);
      font-weight: bold;
      margin-bottom: 2rem;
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

    .btn-danger {
      background-color: #c62828;
      border: none;
    }

    .btn-danger:hover {
      background-color: #8e0000;
    }

    table {
      background-color: #fff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
      border-radius: 8px;
      overflow: hidden;
    }

    table th {
      background-color: var(--vinho);
      color: white;
    }

    .alert-success {
      background-color: #d0f0d6;
      border-left: 5px solid var(--verde-escuro);
      color: #2e7d32;
    }
  </style>

</head>
<body>
  <div class="container mt-4">
    <h1>Usuários cadastrados</h1>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('users.create') }}" class="btn btn-success mb-3">Cadastrar Novo Usuário</a>

    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
        <tr>
          <td>{{ $user->id }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm">Editar</a>

            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
              @csrf
              @method('DELETE')
              <button onclick="return confirm('Deseja excluir este usuário?')" type="submit" class="btn btn-danger btn-sm">Excluir</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>