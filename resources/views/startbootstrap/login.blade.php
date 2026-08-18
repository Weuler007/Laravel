<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header bg-success text-white">
            <h4 class="mb-0">Login</h4>
          </div>
          <div class="card-body">
            {{-- Mensagem exibida depois de um cadastro concluído. --}}
            @if (session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
            @endif

            {{-- Erros genéricos impedem revelar se o email existe no sistema. --}}
            @if ($errors->any())
            <div class="alert alert-danger">
              {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
              {{-- Protege o formulário contra CSRF. --}}
              @csrf

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
              </div>

              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label" for="remember">Manter conectado</label>
              </div>

              <button type="submit" class="btn btn-success w-100">Entrar</button>
            </form>
          </div>
        </div>
        <p class="text-center mt-3">
          Não possui conta? <a href="{{ route('register.create') }}" class="text-success fw-bold">Cadastre-se</a>
        </p>
      </div>
    </div>
  </div>
</body>

</html>
