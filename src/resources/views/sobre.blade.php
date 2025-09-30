<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Conecta-Fácil - Sobre</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body { font-family: "Montserrat", sans-serif; margin:0; background:#000; color:#fff; }
    
  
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
    .sidebar a:hover { background:#333; color:#FFD700; }
    .sidebar i { font-size:26px; margin-right:10px; }
    .sidebar.open { width: 250px; }

   
    #main { max-width:1000px; margin:0 auto; padding:20px; text-align:center; }

  
    h1.page-title { color:#FFD700; font-weight:800; margin:30px 0; font-size:clamp(34px,6vw,72px); letter-spacing:2px; }
    h2, h3 { color:#FFD700; margin:20px 0 10px; }


    .w3-text-grey { color:#dcdcdc; }
    iframe { border-radius:8px; margin-bottom:20px; }

   
    .stats { display:flex; flex-wrap:wrap; justify-content:space-around; margin-top:20px; }
    .stat { flex:1 1 120px; margin:10px; background:#111; padding:20px; border-radius:10px; }
    .stat span { font-size:28px; font-weight:700; display:block; margin-bottom:8px; }

    @media(max-width:768px){
      .stats { flex-direction:column; align-items:center; }
      iframe { height:200px; }
    }
  </style>
</head>
<body>

 
  <span class="menu-btn" id="menuBtn">&#9776;</span>

 
  <nav class="sidebar" id="mySidebar">
    <a href="javascript:void(0)" onclick="toggleMenu()">✖ Fechar</a>
    <a href="{{route('index')}}"><i class="fa fa-home"></i> Início</a>
    <a href="{{route('sobre')}}"><i class="fa fa-user"></i> Sobre</a>
    <a href="{{route('contato')}}"><i class="fa fa-envelope"></i> Contato</a>
    <a href="{{route('ajuda')}}"><i class="fa fa-question-circle"></i> Ajuda</a>
  </nav>

  
  <div id="main">
    <h1 class="page-title">Quem Somos</h1>
    <p class="w3-text-grey">Nossa missão é promover inclusão digital com acessibilidade e sustentabilidade.</p>

    <h2>Nossos Projetos</h2>
    <p class="w3-text-grey">Desenvolvemos iniciativas em comunidades de baixa renda, levando acesso à internet, capacitação digital, e incentivo ao empreendedorismo local.</p>
    <p class="w3-text-grey">Abaixo podem ver um pequeno vídeo de demonstração:</p>

    <div class="w3-row-padding">
      <div class="w3-col s12 m6">
        <iframe width="100%" height="250" src="https://www.youtube.com/embed/hh_2Fkk5zS0" frameborder="0" allowfullscreen></iframe>
      </div>
      <div class="w3-col s12 m6">
        <iframe width="100%" height="250" src="https://www.youtube.com/embed/52kX9waEaJw" frameborder="0" allowfullscreen></iframe>
      </div>
    </div>

    <h3>Números</h3>
    <div class="stats">
      <div class="stat"><span>22+</span>Parceiros</div>
      <div class="stat"><span>35+</span>Projetos Realizados</div>
      <div class="stat"><span>89+</span>Clientes Satisfeitos</div>
      <div class="stat"><span>58+</span>Reuniões</div>
    </div>
  </div>

 
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper"></div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>

  <script>
    function toggleMenu(){
      const sidebar = document.getElementById("mySidebar");
      const btn = document.getElementById("menuBtn");
      sidebar.classList.toggle("open");
      btn.classList.toggle("active");
    }
    document.getElementById("menuBtn").addEventListener("click", toggleMenu);
  </script>

</body>
</html>
