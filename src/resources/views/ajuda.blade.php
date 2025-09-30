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

   
    body::before {
  content: "";
  position: fixed;
  bottom: 4 vw; 
  left: 50%;
  width: 80vw; 
  height: 80vw;
  max-width: 700px;
  max-height: 700px;
  background: url("/img/pngtree-cartoon-cat-with-question-mark-and-thought-bubble-in-comic-book-png-image_12983066.png") no-repeat center/contain;
  opacity: 0.1;
  transform: translateX(-50%);
  z-index: -1;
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
  <!-- restante do seu código igual -->

  
  
   <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Conecta-Fácil - Ajuda</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body,h1,h2,h3,h4,h5,h6 { font-family:"Montserrat",sans-serif }
    body { margin:0; background:#000; color:#fff; }

    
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

    section { margin-top: 40px; }
    .faq { margin: 20px 0; text-align: left; }
    .faq h4 { cursor: pointer; }
  </style>
</head>
<body class="w3-black">

  
  <span class="menu-btn" id="menuBtn">&#9776;</span>

 
  <nav class="sidebar" id="mySidebar">
    <a href="javascript:void(0)" onclick="toggleMenu()">✖ Fechar</a>
    <a href="{{route('index')}}"><i class="fa fa-home"></i> Início</a>
    <a href="{{route('sobre')}}"><i class="fa fa-user"></i> Sobre</a>
    <a href="{{route('contato')}}"><i class="fa fa-envelope"></i> Contato</a>
    <a href="{{route('ajuda')}}"><i class="fa fa-question-circle"></i> Ajuda</a>
  </nav>

  <div class="w3-padding-large" id="main">
    <header class="w3-container w3-center w3-padding-64">
      <h1 class="w3-jumbo">Central de Ajuda</h1>
      <p class="w3-text-grey">Aqui você encontra respostas rápidas para suas dúvidas.</p>
    </header>

    <section class="w3-content w3-padding-64 w3-text-grey" style="max-width:800px">
      <h2 class="w3-text-light-grey">Perguntas Frequentes (FAQ)</h2>

      <div class="faq">
        <h4 onclick="toggleAnswer(this)" class="w3-text-light-blue"><i class="fa fa-plus"></i> Como faço meu cadastro?</h4>
        <p class="w3-hide">Vá até a aba <b>Login</b> no menu lateral, preencha seus dados e clique em <b>Cadastrar</b>. Você também pode entrar usando Google ou Facebook.</p>
      </div>

      <div class="faq">
        <h4 onclick="toggleAnswer(this)" class="w3-text-light-blue"><i class="fa fa-plus"></i> Esqueci minha senha, e agora?</h4>
        <p class="w3-hide">Na tela de Login haverá em breve a opção <b>Esqueci minha senha</b>. Por enquanto, entre em contato na aba <b>Contato</b> e nossa equipe ajudará você.</p>
      </div>

      <div class="faq">
        <h4 onclick="toggleAnswer(this)" class="w3-text-light-blue"><i class="fa fa-plus"></i> Onde encontro os conteúdos para iniciantes?</h4>
        <p class="w3-hide">Na página inicial você encontrará dicas básicas de como começar no mundo digital. Em breve teremos também uma área exclusiva para tutoriais.</p>
      </div>

      <div class="faq">
        <h4 onclick="toggleAnswer(this)" class="w3-text-light-blue"><i class="fa fa-plus"></i> O site é gratuito?</h4>
        <p class="w3-hide">Sim! Todo o conteúdo disponível no Conecta-Fácil é 100% gratuito.</p>
      </div>

      <hr class="w3-opacity">

      <h2 class="w3-text-light-grey">Ainda precisa de ajuda?</h2>
      <p>Se sua dúvida não foi respondida, entre em contato conosco pela aba <b>Contato</b> e retornaremos em breve.</p>
    </section>

    <footer class="w3-center w3-padding-32 w3-text-grey w3-xlarge">
      <i class="fa fa-facebook-official w3-hover-opacity"></i>
      <i class="fa fa-instagram w3-hover-opacity"></i>
      <i class="fa fa-twitter w3-hover-opacity"></i>
      <i class="fa fa-linkedin w3-hover-opacity"></i>
    </footer>
  </div>


  <script>
    function toggleAnswer(el){
      const p = el.nextElementSibling;
      if(p.classList.contains("w3-hide")){
        p.classList.remove("w3-hide");
        el.querySelector("i").className = "fa fa-minus";
      } else {
        p.classList.add("w3-hide");
        el.querySelector("i").className = "fa fa-plus";
      }
    }
  </script>

  
  <script>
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
