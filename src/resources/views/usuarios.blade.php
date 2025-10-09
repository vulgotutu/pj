<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Conecta-Fácil - Editar Cadastro</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      font-family: "Montserrat", sans-serif;
      margin: 0;
      background: #000;
      color: #fff;
    }

    /* --- Caixa de Edição --- */
    .edit-box {
      background: #111;
      margin: 50px auto;
      padding: 30px;
      border-radius: 10px;
      max-width: 500px;
    }

    .edit-box h2 {
      text-align: center;
      color: #FFD700;
      margin-bottom: 20px;
    }

    .edit-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #333;
      border-radius: 6px;
      background: #222;
      color: #FFD700;
      font-size: 16px;
    }

    .edit-box input::placeholder {
      color: #aaa;
    }

    .edit-box button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border: none;
      border-radius: 6px;
      background: #FFD700;
      color: #000;
      font-weight: bold;
      cursor: pointer;
    }

    .edit-box button:hover {
      background: #e6c200;
    }

    /* --- TABELA --- */
    table {
      width: 90%;
      margin: 40px auto;
      border-collapse: collapse;
      text-align: center;
      background: #111;
      color: #FFD700;
      border-radius: 10px;
      overflow: hidden;
    }

    table thead {
      background: #FFD700;
      color: #000;
      font-weight: bold;
    }

    table th, table td {
      padding: 12px;
      border-bottom: 1px solid #333;
    }

    table tr:hover {
      background: #222;
    }

    table i {
      font-size: 18px;
      color: #FFD700;
      margin: 0 6px;
    }

    table i:hover {
      color: #fff;
    }

    footer {
      text-align: center;
      color: #777;
      margin: 30px 0;
      font-size: 14px;
    }

    /* --- Responsivo --- */
    @media(max-width: 600px) {
      .edit-box {
        margin: 30px 10px;
        padding: 20px;
      }

      table {
        font-size: 14px;
      }

      table th, table td {
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="edit-box">
    <h2>Editar Cadastro</h2>

    <form method="POST" action="{{ route('cadastrar') }}">
      @csrf
      <input type="text" name="nome" placeholder="Nome" value="{{$edita['nome']}}" required>
      <input type="email" name="email" placeholder="E-mail" value="{{$edita['email']}}"  required>
      <input type="password" name="senha" placeholder="Senha" value="{{$edita['senha']}}"  required>
      <button type="submit">Salvar Alterações</button>
    </form>
  </div>


  @php $i = 1; @endphp

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>E-mail Cadastrado</th>
        <th>Nome</th>
        <th>Ações</th>
      </tr>
    </thead>

    <tbody>
      @foreach($dados as $item)
      <tr>
        <td>{{ $i }}</td>
        <td>{{ $item['email'] }}</td>
        <td>{{ $item['nome'] }}</td>
        <td>
          <a href="{{ route('cadastros.editar') }}/{{ $item['id'] }}" title="Editar"><i class="fa fa-pencil"></i></a>
          <a href="{{ route('cadastros') }}/{{ $item['id'] }}" title="Apagar"><i class="fa fa-trash"></i></a>
        </td>
      </tr>
      @php $i++; @endphp
      @endforeach
    </tbody>

    <tfoot>
      <tr>
        <th>#</th>
        <th>E-mail Cadastrado</th>
        <th>Nome</th>
        <th>Ações</th>
      </tr>
    </tfoot>
  </table>

  <footer>
    © 2025 Conecta-Fácil — Painel de Edição
  </footer>

</body>
</html>
