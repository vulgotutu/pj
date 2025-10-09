<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login / Cadastro - Conecta Fácil</title>
  
  <!-- Adicionar biblioteca do Google Sign-In -->
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  
  <style>
    body {
      background: #000;
      color: #FFD700;
      font-family: Arial, sans-serif;
      text-align: center;
      padding: 20px;
    }

    h1 {
      font-size: 2em;
      margin-bottom: 20px;
    }

    .card {
      background: #111;
      padding: 20px;
      border-radius: 10px;
      max-width: 400px;
      margin: auto;
      box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
    }

    input, button {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 6px;
      font-size: 1em;
    }

    input {
      background: #222;
      color: #FFD700;
    }

    button {
      background: #FFD700;
      color: #000;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background: #e6c200;
    }

    .google-btn {
      background: #4285F4;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .google-btn img {
      width: 20px;
    }

    .tab {
      display: inline-block;
      padding: 10px 20px;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      font-size: 1em;
    }

    .tab-active {
      border-bottom: 2px solid #FFD700;
      font-weight: bold;
    }

    #loginMsg, #cadMsg, #resetMsg {
      margin-top: 10px;
      font-size: 0.9em;
      color: #FFD700;
    }

    a {
      color: #FFD700;
      text-decoration: underline;
      cursor: pointer;
    }

    a:hover {
      color: #e6c200;
    }

    @media (max-width: 480px) {
      body {
        padding: 10px;
      }

      .card {
        padding: 15px;
      }

      input, button {
        font-size: 0.95em;
      }

      .tab {
        font-size: 0.9em;
        padding: 8px 12px;
      }
    }
  </style>
</head>
<body>

<h1>🔑 Conecta Fácil</h1>

<div>
  <span class="tab tab-active" id="tabLogin" onclick="mostrarLogin()">Login</span>
  <span class="tab" id="tabCadastro" onclick="mostrarCadastro()">Cadastro</span>
</div>

<div class="card">
  <!-- Formulário de Login -->
    <form action="" method='post'>
    @csrf  
    <div id="loginForm">

    <input type="email" name="email" autocomplete='off' id="loginEmail" placeholder="Digite seu e-mail" required>
    
    <input type="password" id="loginSenha" name="senha" autocomplete='off' placeholder="Digite sua senha" required>
    
    <button onclick="fazerLogin()">Entrar</button>
    <button class="google-btn" onclick="iniciarLoginGoogle()">
      <img src="https://www.google.com/favicon.ico" alt="Google Icon">
      Login com Google
    </button>
  
    <p id="loginMsg"></p>
  </div></form>


  <!-- Formulário de Cadastro -->
   <form action="{{route('cadastrar')}}" method="POST"> <div id="cadastroForm" style="display:none;">
    @csrf
    <input type="text" id="cadNome" name="nome" autocomplete='off' placeholder="Digite seu nome (não é obrigatorio)" >

    <input type="email" name="email" autocomplete='off' id="loginEmail" placeholder="Digite seu e-mail" required>
    
    <input type="password" id="loginSenha" name="senha" autocomplete='off' placeholder="Digite sua senha" required>
    
    <button action="{{ route('cadastrar') }}">Cadastrar</button>
    <p id="cadMsg"></p>
  </div></form>

  <!-- Formulário de Redefinição de Senha -->
   <form action="get">
  <div id="resetForm" style="display:none;">
  <input type="email" name="email" autocomplete='off' id="loginEmail" placeholder="Digite seu e-mail" required>
    <button >Enviar link de redefinição</button>
    <p id="resetMsg"></p>
  </div></form>
 
</div>

<script>
function mostrarLogin() {
  document.getElementById("loginForm").style.display = "block";
  document.getElementById("cadastroForm").style.display = "none";
  document.getElementById("resetForm").style.display = "none";
  document.getElementById("tabLogin").classList.add("tab-active");
  document.getElementById("tabCadastro").classList.remove("tab-active");
}

function mostrarCadastro() {
  document.getElementById("loginForm").style.display = "none";
  document.getElementById("cadastroForm").style.display = "block";
  document.getElementById("resetForm").style.display = "none";
  document.getElementById("tabLogin").classList.remove("tab-active");
  document.getElementById("tabCadastro").classList.add("tab-active");
}

function mostrarReset() {
  document.getElementById("loginForm").style.display = "none";
  document.getElementById("cadastroForm").style.display = "none";
  document.getElementById("resetForm").style.display = "block";
  document.getElementById("tabLogin").classList.remove("tab-active");
  document.getElementById("tabCadastro").classList.remove("tab-active");
}

function showMsg(elementId, text, type = 'info') {
  const el = document.getElementById(elementId);
  el.innerText = text;
  if (type === 'error') el.style.color = '#ff6b6b';
  else if (type === 'success') el.style.color = '#7CFC00';
  else el.style.color = '#FFD700';
}

async function cadastrarUsuario() {
  const nome = document.getElementById("cadNome").value.trim();
  const email = document.getElementById("cadEmail").value.trim();
  const senha = document.getElementById("cadSenha").value;

  if (!nome || !email || !senha) {
    showMsg('cadMsg', '⚠️ Preencha todos os campos.', 'error');
    return;
  }

  const btn = document.querySelector('#cadastroForm button');
  const originalText = btn.innerText;
  try {
    btn.disabled = true;
    btn.innerText = 'Cadastrando...';

    const resposta = await fetch("/api/usuarios", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify({ nome, email, senha })
    });

    const data = await resposta.json().catch(() => null);

    if (resposta.ok) {
      showMsg('cadMsg', '✅ Cadastro realizado!', 'success');
      setTimeout(() => { window.location.href = "{{route('index')}}"; }, 1800);
      return;
    }

    if (resposta.status === 422 && data && data.errors) {
      const first = Object.values(data.errors)[0][0];
      showMsg('cadMsg', '⚠️ ' + first, 'error');
      return;
    }

    const err = (data && (data.message || data.erro || data.mensagem)) || resposta.statusText;
    showMsg('cadMsg', '❌ ' + err, 'error');

  } catch (err) {
    console.error(err);
    showMsg('cadMsg', '❌ Erro ao conectar com o servidor.', 'error');
  } finally {
    btn.disabled = false;
    btn.innerText = originalText;
  }
}

async function fazerLogin() {
  const email = document.getElementById("loginEmail").value.trim();
  const senha = document.getElementById("loginSenha").value;

  if (!email || !senha) {
    showMsg('loginMsg', '⚠️ Preencha todos os campos.', 'error');
    return;
  }

  const btn = document.querySelector('#loginForm button');
  const originalText = btn.innerText;
  try {
    btn.disabled = true;
    btn.innerText = 'Entrando...';

    const resposta = await fetch("/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify({ email, senha })
    });

    const data = await resposta.json().catch(() => null);

    if (resposta.ok) {
      showMsg('loginMsg', '✅ Login realizado!', 'success');
      setTimeout(() => { window.location.href = "{{route('index')}}"; }, 1200);
      return;
    }

    if (resposta.status === 422 && data && data.errors) {
      const first = Object.values(data.errors)[0][0];
      showMsg('loginMsg', '⚠️ ' + first, 'error');
      return;
    }

    const err = (data && (data.message || data.erro || data.mensagem)) || resposta.statusText;
    showMsg('loginMsg', '❌ ' + err, 'error');

  } catch (err) {
    console.error(err);
    showMsg('loginMsg', '❌ Erro ao conectar com o servidor.', 'error');
  } finally {
    btn.disabled = false;
    btn.innerText = originalText;
  }
}

async function redefinirSenha() {
  const email = document.getElementById("resetEmail").value.trim();

  if (!email) {
    showMsg('resetMsg', '⚠️ Preencha o campo de e-mail.', 'error');
    return;
  }

  const btn = document.querySelector('#resetForm button');
  const originalText = btn.innerText;
  try {
    btn.disabled = true;
    btn.innerText = 'Enviando...';

    const resposta = await fetch("/api/reset-password", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify({ email })
    });

    const data = await resposta.json().catch(() => null);

    if (resposta.ok) {
      showMsg('resetMsg', '✅ Link de redefinição enviado para o seu e-mail!', 'success');
      setTimeout(() => { mostrarLogin(); }, 1800);
      return;
    }

    if (resposta.status === 422 && data && data.errors) {
      const first = Object.values(data.errors)[0][0];
      showMsg('resetMsg', '⚠️ ' + first, 'error');
      return;
    }

    const err = (data && (data.message || data.erro || data.mensagem)) || resposta.statusText;
    showMsg('resetMsg', '❌ ' + err, 'error');

  } catch (err) {
    console.error(err);
    showMsg('resetMsg', '❌ Erro ao conectar com o servidor.', 'error');
  } finally {
    btn.disabled = false;
    btn.innerText = originalText;
  }
}

function iniciarLoginGoogle() {
  const btn = document.querySelector('#loginForm .google-btn');
  btn.disabled = true;
  btn.innerText = 'Carregando...';

  // Inicializar o Google Sign-In
  google.accounts.id.initialize({
    client_id: 'SEU_CLIENT_ID_DO_GOOGLE.apps.googleusercontent.com', // Substitua pelo seu Client ID
    callback: handleGoogleSignIn,
    auto_select: false, // Evita login automático para sempre mostrar o seletor de contas
    prompt_parent_id: 'loginForm' // Garante que o prompt apareça próximo ao formulário
  });

  // Forçar a exibição do prompt de seleção de contas
  google.accounts.id.prompt((notification) => {
    if (notification.isNotDisplayed() || notification.isSkippedMoment()) {
      console.warn('Prompt do Google não exibido:', notification.getNotDisplayedReason() || notification.getSkippedReason());
      btn.disabled = false;
      btn.innerText = 'Login com Google';
      showMsg('loginMsg', '❌ Falha ao exibir o seletor de contas. Tente novamente.', 'error');
    }
  });
}

async function handleGoogleSignIn(response) {
  const btn = document.querySelector('#loginForm .google-btn');
  try {
    btn.innerText = 'Autenticando...';

    const resposta = await fetch("/api/google-login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify({ token: response.credential })
    });

    const data = await resposta.json().catch(() => null);

    if (resposta.ok) {
      showMsg('loginMsg', '✅ Login com Google realizado!', 'success');
      setTimeout(() => { window.location.href = "{{route('index')}}"; }, 1200);
      return;
    }

    const err = (data && (data.message || data.erro || data.mensagem)) || resposta.statusText;
    showMsg('loginMsg', '❌ ' + err, 'error');

  } catch (err) {
    console.error(err);
    showMsg('loginMsg', '❌ Erro ao conectar com o servidor.', 'error');
  } finally {
    btn.disabled = false;
    btn.innerText = 'Login com Google';
  }
}
</script>

<div vw class="enabled">
  <div vw-access-button class="active"></div>
  <div vw-plugin-wrapper></div>
</div>
<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>

</body>
</html>