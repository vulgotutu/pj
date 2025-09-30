<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aprenda Online - Conecta-Fácil</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body,h1,h2,h3,h4,h5,h6 { font-family:"Montserrat",sans-serif }
    body { margin:0; background:#000; color:#fff; }

    .card { background:#1c1c1c; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.3); margin:10px auto; text-align:center }
    iframe { width:100%; max-width:800px; height:450px; border:none; border-radius:10px; margin:10px 0; }

    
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
    section { margin-top: 40px; }
  </style>
</head>
<body class="w3-black">


  <span class="menu-btn" id="menuBtn">&#9776;</span>

 
  <nav class="sidebar" id="mySidebar">
    <a href="javascript:void(0)" onclick="toggleMenu()">✖ Fechar</a>
    <a href="{{route('index')}}"><i class="fa fa-home"></i> Início</a>
    <a href="{{route('aprenda')}}"><i class="fa fa-laptop"></i> Aprenda</a>
    <a href="{{route('comunidade')}}"><i class="fa fa-users"></i> Comunidade</a>
    <a href="{{route('acessibilidade')}}"><i class="fa fa-universal-access"></i> Acessibilidade</a>
  </nav>

  
  <div class="w3-padding-large" id="main">
    <header class="w3-container w3-center w3-padding-64">
      <h1 class="w3-jumbo">Aprenda Online</h1>
      <p class="w3-text-grey">Tutoriais, vídeos e materiais educativos para você aprender no seu ritmo.</p>
    </header>

    <section class="w3-content w3-padding-64 w3-center" style="max-width:800px">
      <h2 class="w3-text-light-grey">Vídeos de aprendizado</h2>

      <h2>Química</h2>
      <iframe src="https://www.youtube.com/embed/lNqTLJo38aA?si=HWIHL3UmZP0up2k2" allowfullscreen></iframe>

      <h2>Matemática</h2>
      <iframe src="https://www.youtube.com/embed/rDEJDS5zJ3U?si=sSWsqLTRB7YSS8mn" allowfullscreen></iframe>

      <h2>Biologia</h2>
      <iframe src="https://www.youtube.com/embed/srf-FQLPVnE?si=6W3Ip_fEMV1_LRlM" allowfullscreen></iframe>

      <h2>Física</h2>
      <iframe src="https://www.youtube.com/embed/G3ZvbvZHx3E?si=IH56CAn1e-OgosVs" allowfullscreen></iframe>

      <h2>História</h2>
      <iframe src="https://www.youtube.com/embed/epvOGS1xg_o?si=bZBQAXgXiUbu9m5t" allowfullscreen></iframe>

     


      <p class="w3-text-grey">Explore nossa coleção de vídeos tutoriais e aprenda habilidades digitais passo a passo.</p>
    </section>

    <footer class="w3-center w3-padding-32 w3-text-grey w3-xlarge">
      <i class="fa fa-facebook-official w3-hover-opacity"></i>
      <i class="fa fa-instagram w3-hover-opacity"></i>
      <i class="fa fa-twitter w3-hover-opacity"></i>
      <i class="fa fa-linkedin w3-hover-opacity"></i>
    </footer>
  </div>

 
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
