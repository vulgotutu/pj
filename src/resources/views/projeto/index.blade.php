<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Conecta-Fácil - Início</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body,h1,h2,h3,h4,h5,h6 { font-family:"Montserrat",sans-serif }
    .w3-sidebar{ width:120px; background:#202020 }
    #main{ margin-left:120px }
    @media(max-width:768px){ #main{ margin-left:0; padding:10px } }
    .card { background:#1c1c1c; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.3); margin:10px; text-align:center; cursor:pointer; transition: transform 0.2s; }
    .card:hover { transform: scale(1.05); }
    .cards-container { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; }
    a { text-decoration: none; color: inherit; }
  </style>
</head>
<body class="w3-black">

  <!-- Sidebar -->
  <nav class="w3-sidebar w3-bar-block w3-small w3-center">
    <img src="/img/logo.png" style="width:100%">
    <a href="index.html" class="w3-bar-item w3-button w3-padding-large w3-black"><i class="fa fa-home w3-xxlarge"></i><p>INÍCIO</p></a>
    <a href="sobre.html" class="w3-bar-item w3-button w3-padding-large w3-hover-black"><i class="fa fa-user w3-xxlarge"></i><p>SOBRE</p></a>
    <a href="login.html" class="w3-bar-item w3-button w3-padding-large w3-hover-black"><i class="fa fa-sign-in w3-xxlarge"></i><p>LOGIN</p></a>
    <a href="contato.html" class="w3-bar-item w3-button w3-padding-large w3-hover-black"><i class="fa fa-envelope w3-xxlarge"></i><p>CONTATO</p></a>
    <a href="ajuda.html" class="w3-bar-item w3-button w3-padding-large w3-hover-black"><i class="fa fa-question-circle w3-xxlarge"></i><p>AJUDA</p></a>
  </nav>

  <!-- Conteúdo -->
  <div class="w3-padding-large" id="main">

    <!-- Banner -->
    <header class="w3-container w3-center w3-padding-64">
      <h1 class="w3-jumbo">Bem-vindo ao Conecta-Fácil 📡</h1>
      <p class="w3-text-grey">Facilitando a inclusão digital para todos</p>
      <a href="login.html" class="w3-button w3-light-grey w3-padding-large w3-margin-top">Começar Agora</a>
    </header>

    <!-- Benefícios -->
    <section class="w3-content w3-padding-64" style="max-width:1000px">
      <h2 class="w3-text-light-grey w3-center">Por que usar o Conecta-Fácil?</h2>
      <div class="cards-container">
        <a href="aprenda.html">
          <div class="card">
            <i class="fa fa-laptop w3-xxlarge"></i>
            <h4>Aprenda Online</h4>
            <p>Tutoriais gratuitos e práticos.</p>
          </div>
        </a>
        <a href="comunidade.html">
          <div class="card">
            <i class="fa fa-users w3-xxlarge"></i>
            <h4>Comunidade</h4>
            <p>Apoio entre usuários.</p>
          </div>
        </a>
        <a href="acessibilidade.html">
          <div class="card">
            <i class="fa fa-universal-access w3-xxlarge"></i>
            <h4>Acessibilidade</h4>
            <p>Recursos para todos acessarem os conteúdos.</p>
          </div>
        </a>
      </div>
    </section>

    <!-- Depoimentos -->
    <section class="w3-content w3-padding-64 w3-center" style="max-width:800px">
      <h2 class="w3-text-light-grey">O que dizem nossos usuários</h2>
      <div class="cards-container">
        <div class="card"><p>“Consegui aprender a usar o computador para o meu trabalho graças ao Conecta-Fácil.” – Maria, 34 anos</p></div>
        <div class="card"><p>“Agora posso acessar serviços online sem depender de ninguém.” – João, 52 anos</p></div>
      </div>
    </section>

    <!-- CTA -->
    <section class="w3-content w3-padding-64 w3-center" style="max-width:800px">
      <h2 class="w3-text-light-grey">Faça parte da mudança digital!</h2>
      <p class="w3-text-grey">Cadastre-se gratuitamente e aprenda no seu ritmo.</p>
      <a href="login.html" class="w3-button w3-light-grey w3-padding-large">Criar Conta</a>
    </section>

    <!-- Mini FAQ -->
    <section class="w3-content w3-padding-64" style="max-width:800px">
      <h2 class="w3-text-light-grey">Perguntas rápidas</h2>
      <p><b>É gratuito?</b> Sim, 100% grátis.</p>
      <p><b>Preciso ter experiência?</b> Não, começamos do zero.</p>
      <p><b>Onde tiro dúvidas?</b> Na aba <a href="ajuda.html">Ajuda</a> ou em <a href="contato.html">Contato</a>.</p>
    </section>

    <!-- Rodapé -->
    <footer class="w3-center w3-padding-32 w3-text-grey w3-xlarge">
      <i class="fa fa-facebook-official w3-hover-opacity"></i>
      <i class="fa fa-instagram w3-hover-opacity"></i>
      <i class="fa fa-twitter w3-hover-opacity"></i>
      <i class="fa fa-linkedin w3-hover-opacity"></i>
    </footer>
  </div>
</body>
</html>
