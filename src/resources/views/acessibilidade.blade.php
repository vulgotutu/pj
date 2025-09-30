<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acessibilidade - Conecta-Fácil</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body { font-family:"Montserrat", sans-serif; margin:0; background:#000; color:#fff; }
    .page-title { text-align:center; color:#FFD700; margin:40px 0; font-size:42px; font-weight:bold; }
    .options { max-width:800px; margin:auto; }

    .card {
      background:#111;
      padding:20px;
      border-radius:10px;
      margin:20px 0;
      text-align:center;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    .card h3 { color:#FFD700; margin-bottom:12px; }
    .card button {
      background:#FFD700;
      border:none;
      padding:12px 20px;
      border-radius:6px;
      font-weight:bold;
      cursor:pointer;
    }
    .card button:hover { background:#e6c200; }

   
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

    /* Conteúdo centralizado */
    #main { max-width:1000px; margin:0 auto; padding:20px; text-align:center; }

    /* Ajustes visuais */
    .high-contrast { background:#000 !important; color:#FFD700 !important; }
    .large-text { font-size: 1.3em; }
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
    <a href="{{route('acessibilidade')}}"><i class="fa fa-universal-access"></i> Acessibilidade</a>
  </nav>

  
  <div id="main">
    <h1 class="page-title">Opções de Acessibilidade</h1>
    <div class="options">
      
      <div class="card">
        <h3><i class="fa fa-volume-up"></i> Leitor de Tela</h3>
        <p>Ouça os textos do site sendo lidos em voz alta.</p>
        <button onclick="toggleLeitor()">Ativar Leitura</button>
      </div>

     
      <div class="card">
        <h3><i class="fa fa-eye"></i> Ajustes Visuais</h3>
        <p>Ative contraste alto e aumente o tamanho do texto.</p>
        <button onclick="toggleVisual()">Ativar Ajustes</button>
      </div>

     
      <div class="card">
        <h3><i class="fa fa-sign-language"></i> Libras</h3>
        <p>Ative o tradutor VLibras para Libras.</p>
        <button onclick="toggleVLibras()">Ativar Libras</button>
      </div>
    </div>
  </div>

  
  <script>
   
    function toggleMenu(){
      const sidebar = document.getElementById("mySidebar");
      const btn = document.getElementById("menuBtn");
      sidebar.classList.toggle("open");
      btn.classList.toggle("active");
    }
    document.getElementById("menuBtn").addEventListener("click", toggleMenu);


    let leituraAtiva = false;
    function toggleLeitor() {
      leituraAtiva = !leituraAtiva;
      alert(leituraAtiva ? "🔊 Leitor de tela ativado! Clique em qualquer texto para ouvir." : "Leitor de tela desativado.");
      if (leituraAtiva) document.body.addEventListener("click", speakText);
      else document.body.removeEventListener("click", speakText);
    }
    function speakText(e){
      const text = e.target.innerText;
      if(text){
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = "pt-BR";
        speechSynthesis.speak(utterance);
      }
    }

    
    let visualAtivo = false;
    function toggleVisual(){
      visualAtivo = !visualAtivo;
      document.body.classList.toggle("high-contrast", visualAtivo);
      document.body.classList.toggle("large-text", visualAtivo);
      alert(visualAtivo ? "👓 Ajustes visuais ativados!" : "Ajustes visuais desativados.");
    }

  
    function toggleVLibras(){ alert("🤟 O VLibras já está ativo no canto da tela!"); }
  </script>

 
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper"></div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>

</body>
</html>
