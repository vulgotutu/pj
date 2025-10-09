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
        /* Estilos base */
        body { font-family: "Montserrat", sans-serif; margin:0; background:#000; color:#fff; }
        
        /* Menu e Sidebar */
        .menu-btn {
            position: fixed; top: 10px; left: 15px; font-size: 28px;
            background: #111; color: #FFD700; padding: 8px 12px;
            border-radius: 6px; cursor: pointer; z-index: 1001;
            transition: transform 0.3s ease;
        }
        .menu-btn.active { transform: rotate(90deg); }
        .sidebar {
            height: 100%; width: 0; position: fixed; top: 0; left: 0;
            background-color: #111; overflow-x: hidden; transition: 0.4s;
            padding-top: 60px; z-index: 1000;
        }
        .sidebar a {
            padding: 15px 25px; text-decoration: none; font-size: 20px;
            color: #f1f1f1; display: block; transition: 0.3s; text-align: left;
        }
        .sidebar a:hover { background:#333; color:#FFD700; }
        .sidebar i { font-size:26px; margin-right:10px; }
        .sidebar.open { width: 250px; }

        /* Conteúdo Principal */
        #main { max-width:1000px; margin:0 auto; padding:20px; text-align:center; }
        h1.page-title { color:#FFD700; font-weight:800; margin:30px 0; font-size:clamp(34px,6vw,72px); letter-spacing:2px; }
        h2, h3 { color:#FFD700; margin:20px 0 10px; }
        .w3-text-grey { color:#dcdcdc; }
        iframe { border-radius:8px; margin-bottom:20px; }

        /* Estatísticas */
        .stats { display:flex; flex-wrap:wrap; justify-content:space-around; margin-top:20px; }
        .stat { flex:1 1 120px; margin:10px; background:#111; padding:20px; border-radius:10px; }
        .stat span { font-size:28px; font-weight:700; display:block; margin-bottom:8px; }

        /* Media Queries */
        @media(max-width:768px){
            .stats { flex-direction:column; align-items:center; }
            iframe { height:200px; }
        }

        /* Caixa de edição (ADMIN) */
        .edit-box {
            display: none; 
            background:#111; margin:30px auto; padding:20px;
            border-radius:10px; max-width:700px; text-align:left;
        }
        .edit-box input, .edit-box textarea, .edit-box button {
            width:100%; padding:10px; margin:8px 0;
            border:none; border-radius:6px; font-size:15px;
        }
        .edit-box input, .edit-box textarea { background:#222; color:#FFD700; }
        .edit-box button { background:#FFD700; color:#000; font-weight:bold; cursor:pointer; }
        .edit-box button:hover { background:#e6c200; }
        .edit-actions { display:flex; gap:10px; }
        .edit-actions button { flex:1; }

        /* Botão para ativar o Modo Admin - SUTIL (Lápis) */
        #adminToggleBtn {
            position: fixed; bottom: 15px; right: 15px;
            background: #222; /* Fundo escuro */
            color: #FFD700; /* Cor do ícone */
            font-size: 20px; 
            width: 40px; height: 40px; 
            border-radius: 50%; /* Redondo */
            border: 2px solid #333; 
            cursor: pointer; z-index: 100;
            display: flex; justify-content: center; align-items: center;
            transition: background 0.3s;
        }
        #adminToggleBtn:hover {
            background: #333; 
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
        <p id="sobreTexto" class="w3-text-grey">Nossa missão é promover inclusão digital com acessibilidade e sustentabilidade.</p>

        <h2>Nossos Projetos</h2>
        <p id="projetosTexto" class="w3-text-grey">Desenvolvemos iniciativas em comunidades de baixa renda, levando acesso à internet, capacitação digital, e incentivo ao empreendedorismo local.</p>
        <p class="w3-text-grey">Abaixo podem ver um pequeno vídeo de demonstração:</p>

        <div class="w3-row-padding">
            <div class="w3-col s12 m6">
                <iframe id="video1" width="100%" height="250" src="https://www.youtube.com/embed/hh_2Fkk5zS0" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="w3-col s12 m6">
                <iframe id="video2" width="100%" height="250" src="https://www.youtube.com/embed/52kX9waEaJw" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>

        <h3>Números</h3>
        <div class="stats">
            <div class="stat"><span id="parceiros">22+</span>Parceiros</div>
            <div class="stat"><span id="projetos">35+</span>Projetos Realizados</div>
            <div class="stat"><span id="clientes">89+</span>Clientes Satisfeitos</div>
            <div class="stat"><span id="reunioes">58+</span>Reuniões</div>
        </div>
    </div>

    <div class="edit-box" id="editBox">
        <h2>Cadastrar Conteúdo</h2>
        <textarea id="editSobre" placeholder="Editar texto Quem Somos"></textarea>
        <textarea id="editProjetosTexto" placeholder="Editar texto Projetos"></textarea>
        <input type="text" id="editVideo1" placeholder="Link do Vídeo 1 (URL Completa do YouTube)">
        <input type="text" id="editVideo2" placeholder="Link do Vídeo 2 (URL Completa do YouTube)">
        <input type="text" id="editParceiros" placeholder="Qtd. Parceiros (ex: 22+)">
        <input type="text" id="editProjetos" placeholder="Qtd. Projetos (ex: 35+)">
        <input type="text" id="editClientes" placeholder="Qtd. Clientes (ex: 89+)">
        <input type="text" id="editReunioes" placeholder="Qtd. Reuniões (ex: 58+)">
        
        <div class="edit-actions">
            <button onclick="atualizarSobre()">Salvar Alterações</button>
            <button onclick="desfazerAlteracoes()">Desfazer Alterações</button>
        </div>
    </div>

    <button id="adminToggleBtn" title="Modo Admin">✏️</button>

    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper></div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>

    <script>
        // A senha de administrador foi alterada para "senha"
        const ADMIN_PASSWORD = "senha"; 
        let estadoOriginal = {};
        
        // --- Funções de Edição de Conteúdo ---

        function salvarEstadoOriginal(){
            if(Object.keys(estadoOriginal).length > 0) return; 

            estadoOriginal = {
                sobre: document.getElementById("sobreTexto").innerText,
                projetosTexto: document.getElementById("projetosTexto").innerText,
                video1: document.getElementById("video1").src,
                video2: document.getElementById("video2").src,
                parceiros: document.getElementById("parceiros").innerText,
                projetos: document.getElementById("projetos").innerText,
                clientes: document.getElementById("clientes").innerText,
                reunioes: document.getElementById("reunioes").innerText,
            };
            alert("Estado original salvo. Use 'Desfazer Alterações' para reverter.");
        }

        function atualizarSobre(){
            if(Object.keys(estadoOriginal).length === 0){
                salvarEstadoOriginal(); 
            }

            const sobre = document.getElementById("editSobre").value;
            const projetosTexto = document.getElementById("editProjetosTexto").value;
            const v1 = document.getElementById("editVideo1").value;
            const v2 = document.getElementById("editVideo2").value;
            const parceiros = document.getElementById("editParceiros").value;
            const projetos = document.getElementById("editProjetos").value;
            const clientes = document.getElementById("editClientes").value;
            const reunioes = document.getElementById("editReunioes").value;
            
            if(sobre) document.getElementById("sobreTexto").innerText = sobre;
            if(projetosTexto) document.getElementById("projetosTexto").innerText = projetosTexto;
            if(v1) document.getElementById("video1").src = formatYouTubeUrl(v1);
            if(v2) document.getElementById("video2").src = formatYouTubeUrl(v2);
            if(parceiros) document.getElementById("parceiros").innerText = parceiros;
            if(projetos) document.getElementById("projetos").innerText = projetos;
            if(clientes) document.getElementById("clientes").innerText = clientes;
            if(reunioes) document.getElementById("reunioes").innerText = reunioes;
            
            // Limpa os campos após salvar
            document.querySelectorAll('.edit-box input, .edit-box textarea').forEach(el => el.value = '');
            
            alert("Conteúdo atualizado com sucesso!");
        }

        function desfazerAlteracoes(){
            if(Object.keys(estadoOriginal).length === 0){
                alert("Nenhuma alteração registrada para desfazer!");
                return;
            }
            
            document.getElementById("sobreTexto").innerText = estadoOriginal.sobre;
            document.getElementById("projetosTexto").innerText = estadoOriginal.projetosTexto;
            document.getElementById("video1").src = estadoOriginal.video1;
            document.getElementById("video2").src = estadoOriginal.video2;
            document.getElementById("parceiros").innerText = estadoOriginal.parceiros;
            document.getElementById("projetos").innerText = estadoOriginal.projetos;
            document.getElementById("clientes").innerText = estadoOriginal.clientes;
            document.getElementById("reunioes").innerText = estadoOriginal.reunioes;

            estadoOriginal = {}; 
            alert("Alterações desfeitas. Conteúdo restaurado ao estado inicial.");
        }

        // --- Função para Formatamento de URL do YouTube ---
        function formatYouTubeUrl(url) {
            const regex = /(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
            const match = url.match(regex);
            
            if (match && match[1]) {
                return `https://www.youtube.com/embed/${match[1]}`;
            }
            return url; 
        }

        // --- Funções de Interface (Menu e Admin) ---

        function toggleMenu(){
            const sidebar = document.getElementById("mySidebar");
            const btn = document.getElementById("menuBtn");
            sidebar.classList.toggle("open");
            btn.classList.toggle("active");
        }
        document.getElementById("menuBtn").addEventListener("click", toggleMenu);

        // Função principal para alternar o modo Admin com senha e pré-preenchimento
        document.getElementById("adminToggleBtn").addEventListener("click", function(){
            const editBox = document.getElementById("editBox");
            const btn = this;

            // 1. Se o modo admin já está ativo, desativa e sai.
            if (editBox.style.display === "block") {
                editBox.style.display = "none";
                btn.innerHTML = "✏️"; // Volta para o lápis
                return;
            }

            // 2. Pede a senha
            const senha = prompt("Digite a senha de administrador para editar:");

            if (senha === ADMIN_PASSWORD) {
                // 3. Pré-preenche os campos de edição
                document.getElementById("editSobre").value = document.getElementById("sobreTexto").innerText;
                document.getElementById("editProjetosTexto").value = document.getElementById("projetosTexto").innerText;
                document.getElementById("editVideo1").value = document.getElementById("video1").src;
                document.getElementById("editVideo2").value = document.getElementById("video2").src;
                document.getElementById("editParceiros").value = document.getElementById("parceiros").innerText;
                document.getElementById("editProjetos").value = document.getElementById("projetos").innerText;
                document.getElementById("editClientes").value = document.getElementById("clientes").innerText;
                document.getElementById("editReunioes").value = document.getElementById("reunioes").innerText;

                // 4. Mostra o painel
                editBox.style.display = "block";
                btn.innerHTML = "❌"; // Usa um 'X' para fechar quando o modo está ativo
            } else {
                alert("Senha incorreta!");
            }
        });
    </script>

</body>
</html>