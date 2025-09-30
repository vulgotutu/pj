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
    body {
      margin:0;
      background:#000000;
      color:#fff;
      position: relative;
      overflow-x: hidden;
    }

    /* LOGO DE FUNDO COMO SOL */
    body::before {
  content: "";
  position: fixed;
  top: -200px;       /* para PC */
  left: 51%;
  width: 100vw;
  height: 100vw;
  max-width: 700px;
  max-height: 900px;
  background: url("/img/db0a8405-d1d6-423e-9664-3f66e4a60fc0-removebg-preview.png") no-repeat center/contain;
  opacity: 0.23;
  transform: translateX(-50%);
  z-index: -1;
  border-radius: 50%;
}

/* Ajuste para telas menores (celular) */
@media (max-width: 768px) {
  body::before {
    top: -80px;   
    width: 120vw; 
    height: 120vw;
    left: 55%;
  }
}

    .card {
      background:#1c1c1c;
      padding:20px;
      border-radius:10px;
      box-shadow:0 2px 6px rgba(0,0,0,0.3);
      margin:10px auto;
      text-align:center;
    }

    #userControls {
      position: fixed;
      top: 10px;
      right: 20px;
      background: #111;
      color: #FFD700;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      z-index: 999;
    }
    #userControls a {
      text-decoration: none;
      color: inherit;
      margin-right: 10px;
    }
    #userControls a:hover { text-decoration: underline; }

    .menu-btn {
      position: fixed;
      top: 10px;
      left: 15px;
      font-size: 28px;
      background: #111;
      color: #FFD700;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      z-index: 1001;
      transition: transform 0.3s ease;
    }
    .menu-btn.active { transform: rotate(90deg); }

    .sidebar {
      height: 100%;
      width: 0;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #111;
      overflow-x: hidden;
      transition: 0.4s;
      padding-top: 60px;
      z-index: 1000;
    }
    .sidebar a {
      padding: 15px 25px;
      text-decoration: none;
      font-size: 20px;
      color: #f1f1f1;
      display: block;
      transition: 0.3s;
      text-align: left;
    }
    .sidebar a:hover {
      background: #333;
      color: #FFD700;
    }
    .sidebar i {
      font-size: 26px;
      margin-right: 10px;
    }
    .sidebar.open { width: 250px; }

    #main {
      max-width: 1000px;
      margin: 0 auto;
      padding: 20px;
      text-align: center;
    }
    section { margin-top: 60px; }
  </style>


  
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Conecta-Fácil - Início</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body,h1,h2,h3,h4,h5,h6 { font-family:"Montserrat",sans-serif }
    body { margin:0; background:#000; color:#fff; }
    .card { background:#1c1c1c; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.3); margin:10px auto; text-align:center; }

    
    #userControls {
      position: fixed;
      top: 10px;
      right: 20px;
      background: #111;
      color: #FFD700;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      z-index: 999;
    }
    #userControls a {
      text-decoration: none;
      color: inherit;
      margin-right: 10px;
    }
    #userControls a:hover { text-decoration: underline; }

   
    .menu-btn {
      position: fixed;
      top: 10px;
      left: 15px;
      font-size: 28px;
      background: #111;
      color: #FFD700;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      z-index: 1001;
      transition: transform 0.3s ease;
    }
    .menu-btn.active { transform: rotate(90deg); }

   
    .sidebar {
      height: 100%;
      width: 0;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #111;
      overflow-x: hidden;
      transition: 0.4s;
      padding-top: 60px;
      z-index: 1000;
    }
    .sidebar a {
      padding: 15px 25px;
      text-decoration: none;
      font-size: 20px;
      color: #f1f1f1;
      display: block;
      transition: 0.3s;
      text-align: left;
    }
    .sidebar a:hover {
      background: #333;
      color: #FFD700;
    }
    .sidebar i {
      font-size: 26px; /* Ícones maiores */
      margin-right: 10px;
    }
    .sidebar.open { width: 250px; }

   
    #main {
      max-width: 1000px;
      margin: 0 auto;
      padding: 20px;
      text-align: center;
    }
    section { margin-top: 60px; }
  
  </style>
</head>
<body>

  
  <span class="menu-btn" id="menuBtn">&#9776;</span>

  
  <nav class="sidebar" id="mySidebar">
  <a href="{{route('index')}}"><i class="fa fa-home"></i> Início</a>
    <a href="{{route('sobre')}}"><i class="fa fa-user"></i> Sobre</a>
    <a href="{{route('contato')}}"><i class="fa fa-envelope"></i> Contato</a>
    <a href="{{route('ajuda')}}"><i class="fa fa-question-circle"></i> Ajuda</a>
  </nav>

 
  <div id="userControls"></div>

  
  <div id="main">

    
    <header class="w3-container w3-center w3-padding-64">
      <h1 class="w3-jumbo">Bem-vindo ao Conecta-Fácil </h1>
      <p class="w3-text-grey">Facilitando a inclusão digital para todos</p>
      <a href="{{route('login')}}" class="w3-button w3-light-grey w3-padding-large w3-margin-top">Começar Agora</a>
    </header>

    
    <section>
      <h2 class="w3-text-light-grey">Por que usar o Conecta-Fácil?</h2>
      <div class="w3-row-padding w3-center">
        <div class="w3-col s12 m4"><div class="card"><i class="fa fa-laptop w3-xxlarge"></i><h4>Aprenda Online</h4><div id="aprendaConteudo"></div></div></div>
        <div class="w3-col s12 m4"><div class="card"><i class="fa fa-users w3-xxlarge"></i><h4>Comunidade</h4><div id="comunidadeConteudo"></div></div></div>
        <div class="w3-col s12 m4"><div class="card"><i class="fa fa-universal-access w3-xxlarge"></i><h4>Acessibilidade</h4><div id="acessibilidadeConteudo"></div></div></div>
      </div>
    </section>

   
    <section>
      <h2 class="w3-text-light-grey">O que dizem nossos usuários</h2>
      <div class="card"><p>“Consegui aprender a usar o computador para o meu trabalho graças ao Conecta-Fácil.” – Maria, 34 anos</p></div>
      <div class="card"><p>“Agora posso acessar serviços online sem depender de ninguém.” – João, 52 anos</p></div>
    </section>

   
    <section>
      <h2 class="w3-text-light-grey">Faça parte da mudança digital!</h2>
      <p class="w3-text-grey">Cadastre-se gratuitamente e aprenda no seu ritmo.</p>
      <a href="{{route('login')}}" class="w3-button w3-light-grey w3-padding-large">Criar Conta</a>
    </section>

    <section>
      <h2 class="w3-text-light-grey">Perguntas rápidas</h2>
      <p><b>É gratuito?</b> Sim, 100% grátis.</p>
      <p><b>Preciso ter experiência?</b> Não, começamos do zero.</p>
      <p><b>Onde tiro dúvidas?</b> Na aba <a href="{{route('ajuda')}}">Ajuda</a> ou em <a href="{{route('contato')}}">Contato</a>.</p>
    </section>

   
    <footer class="w3-center w3-padding-32 w3-text-grey w3-xlarge">
      <i class="fa fa-facebook-official w3-hover-opacity"></i>
      <i class="fa fa-instagram w3-hover-opacity"></i>
      <i class="fa fa-twitter w3-hover-opacity"></i>
      <i class="fa fa-linkedin w3-hover-opacity"></i>
    </footer>
  </div>

  
  <script>
    function atualizarConteudo() {
      const logado = localStorage.getItem("logado");
      const userControls = document.getElementById("userControls");

      if (logado === "true") {
        const usuario = localStorage.getItem("usuario") || "Usuário";
        userControls.innerHTML = `👤 Olá, ${usuario} | <span onclick="logout()" style="cursor:pointer;color:red;">Sair</span>`;
        
        document.getElementById("aprendaConteudo").innerHTML = `<p> <a href="{{route('aprenda')}}">Acessar Vídeos</a></p>`;
        document.getElementById("comunidadeConteudo").innerHTML = `<p> <a href="{{route('comunidade')}}">Entrar na Comunidade</a></p>`;
        document.getElementById("acessibilidadeConteudo").innerHTML = `<p> <a href="{{route('acessibilidade')}}">Ver Recursos</a></p>`;
      } else {
        userControls.innerHTML = `
          <a href="{{route('login')}}" style="color:#FFD700;">🔑 Login</a>
          <a href="{{route('login')}}" style="color:#00FF00;">📝 Cadastrar-se</a>
        `;

        document.getElementById("aprendaConteudo").innerHTML = `<p>🔒 Faça login para acessar</p>`;
        document.getElementById("comunidadeConteudo").innerHTML = `<p>🔒 Faça login para acessar</p>`;
        document.getElementById("acessibilidadeConteudo").innerHTML = `<p>🔒 Faça login para acessar</p>`;
      }
    }

    function logout() {
      localStorage.removeItem("logado");
      localStorage.removeItem("usuario");
      window.location.reload();
    }

    atualizarConteudo();

   
    function toggleMenu() {
      const sidebar = document.getElementById("mySidebar");
      const btn = document.getElementById("menuBtn");
      sidebar.classList.toggle("open");
      btn.classList.toggle("active");
    }

    document.getElementById("menuBtn").addEventListener("click", toggleMenu);
  </script>

 
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper></div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>

</body>
</html>
