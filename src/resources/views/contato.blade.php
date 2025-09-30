<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contato - Conecta-Fácil</title>

  
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

  <style>
    :root{
      --bg:#000;
      --panel:#111;
      --accent:#FFD700;
      --muted:#dcdcdc;
    }
    body,h1,h2,h3,h4,h5,h6 { font-family: "Montserrat", sans-serif; margin:0; color: #fff; background: var(--bg); }
    
   
    .menu-btn {
      position: fixed;
      top: 10px;
      left: 15px;
      font-size: 28px;
      background: #111;
      color: var(--accent);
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
    .sidebar a:hover { background:#333; color:var(--accent); }
    .sidebar i { font-size:26px; margin-right:10px; }
    .sidebar.open { width: 250px; }

    
    #main { max-width:1000px; margin:0 auto; padding:20px; text-align:center; }

   
    .page-title {
      text-align:center;
      color: var(--accent);
      font-weight: 800;
      margin: 30px 0 40px;
      font-size: clamp(34px, 6vw, 72px);
      letter-spacing: 2px;
    }

    
    .contact-section { max-width: 1100px; margin: 0 auto; padding: 10px 10px 60px; }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; text-align:left; }

    .contact-info h3 { color: var(--accent); margin:0 0 12px; font-size:20px; }
    .contact-info p { margin:10px 0; color: #dcdcdc; line-height:1.5; }
    .contact-info .line { display:flex; align-items:center; gap:12px; color:#ddd; margin-top:12px; }
    .contact-info i { color: var(--accent); font-size:20px; }

    .contact-form form { display:flex; flex-direction:column; }
    .contact-form input,
    .contact-form textarea {
      width:100%;
      padding:12px 14px;
      margin:10px 0;
      border-radius:8px;
      border: 1px solid rgba(255,255,255,0.06);
      background: var(--panel);
      color: #fff;
      box-sizing:border-box;
      resize:vertical;
    }
    .contact-form input::placeholder,
    .contact-form textarea::placeholder { color: #9a9a9a; }
    .contact-form button {
      align-self:flex-start;
      padding: 12px 22px;
      border-radius:8px;
      border:none;
      background: var(--accent);
      color:#000;
      font-weight:700;
      cursor:pointer;
      margin-top:6px;
    }
    .contact-form button:hover { filter:brightness(.95); }
    .success { display:none; margin-top:12px; padding:10px 14px; border-radius:8px; background:#0b3; color:#013800; font-weight:700; width: fit-content; }

    @media (max-width:768px){
      .contact-grid { grid-template-columns: 1fr; text-align:center; }
      .contact-form button { align-self:center; width:220px; }
      .contact-info .line { justify-content:center; }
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

 
  <main id="main">
    <h1 class="page-title">ENTRAR EM CONTATO</h1>

    <section class="contact-section">
      <div class="contact-grid">
        <div class="contact-info">
          <h3>NÃO SEJA TÍMIDO</h3>
          <p>Fique à vontade para entrar em contato conosco. Estamos sempre abertos a discutir projetos, ideias criativas ou oportunidades de colaboração.</p>
          <div class="line"><i class="fa fa-envelope"></i> BomdiaECompania@mail.com</div>
          <div class="line"><i class="fa fa-phone"></i> +55 40028922</div>
          <p style="margin-top:18px; font-size:14px;">Suporte também via comunidade e documentação; veja a aba <a href="{{route('ajuda')}}" style="color:var(--accent); text-decoration:none;">Ajuda</a>.</p>
        </div>

        <div class="contact-form">
          <form id="contactForm" novalidate>
            <input id="name" type="text" placeholder="Digite seu nome" required />
            <input id="email" type="email" placeholder="Digite um e-mail válido" required />
            <textarea id="message" rows="6" placeholder="Digite sua mensagem" required></textarea>
            <button type="submit">ENVIAR</button>
            <div id="success" class="success">Mensagem enviada com sucesso!</div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <script>
    
    function toggleMenu(){
      const sidebar = document.getElementById("mySidebar");
      const btn = document.getElementById("menuBtn");
      sidebar.classList.toggle("open");
      btn.classList.toggle("active");
    }
    document.getElementById("menuBtn").addEventListener("click", toggleMenu);

    
    const form = document.getElementById('contactForm');
    const successBox = document.getElementById('success');
    form.addEventListener('submit', function(e){
      e.preventDefault();
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const msg = document.getElementById('message').value.trim();
      if(!name||!email||!msg){ alert('Preencha todos os campos.'); return; }
      if(!/\S+@\S+\.\S+/.test(email)){ alert('Digite um e-mail válido.'); return; }
      successBox.style.display = 'inline-block'; form.reset();
      setTimeout(()=> successBox.style.display='none',4000);
    });
  </script>

 
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper></div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>

</body>
</html>
