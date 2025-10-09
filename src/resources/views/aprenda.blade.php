<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aprenda Online - Conecta-Fácil</title>
   
    <!-- Framework W3.CSS e Fontes/Ícones para um visual limpo -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   
    <style>
        /* Estilos base do tema escuro */
        body,h1,h2,h3,h4,h5,h6 { font-family:"Montserrat",sans-serif }
        body { margin:0; background:#000; color:#fff; }
       
        /* Card do Player Principal */
        .card {
            background:#1c1c1c;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 6px rgba(0,0,0,0.3);
            margin:10px auto;
            text-align:center
        }
       
        /* Contêiner responsivo para o vídeo (16:9 Aspect Ratio) */
        .video-player-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            margin: 20px 0;
            border-radius: 10px;
        }
        iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
        }
       
        /* Estilos para a nova seção de Conteúdo Relacionado */
        #related-content-card {
            background: #2a2a2a;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: left;
        }
        .related-item-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
            justify-content: center;
        }
        .related-lesson-item {
            flex: 1 1 200px; /* Flexível e com largura mínima de 200px */
            background-color: #383838;
            color: #f1f1f1;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.2s, color 0.2s;
            cursor: pointer;
            text-align: center;
        }
        .related-lesson-item:hover {
            background-color: #FFD700;
            color: #1c1c1c;
            font-weight: bold;
        }
        .related-lesson-item strong {
            display: block;
            font-size: 14px;
        }
 
 
        /* Estilos da Lista de Aulas (Grid) */
        .lesson-list-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
            text-align: left;
        }
        .module-block {
            background-color: #2a2a2a;
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid #FFD700; /* Destaque dourado */
        }
        .module-block h3 {
            color: #FFD700;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
            margin-top: 0;
        }
        .lesson-item {
            display: block;
            padding: 10px;
            margin: 5px 0;
            color: #f1f1f1;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.2s, color 0.2s;
            cursor: pointer;
        }
        .lesson-item:hover, .lesson-item.active {
            background-color: #383838;
            color: #FFD700;
        }
        .lesson-item small {
            display: block;
            color: #aaa;
            margin-top: 3px;
        }
 
        /* Estilos do Menu Sidebar (Oculto/Visível) */
        .menu-btn {
            position: fixed; top: 10px; left: 15px; font-size: 28px;
            background: #111; color: #FFD700; padding: 8px 12px;
            border-radius: 6px; cursor: pointer; z-index: 1001; transition: transform 0.3s ease;
        }
        .menu-btn.active { transform: rotate(90deg); }
        .sidebar {
            height: 100%; width: 0; position: fixed; top: 0; left: 0;
            background-color: #111; overflow-x: hidden; transition: 0.4s;
            padding-top: 60px; z-index: 1000;
        }
        .sidebar.open { width: 250px; }
        .sidebar a {
            padding: 15px 25px; text-decoration: none; font-size: 20px;
            color: #f1f1f1; display: block; transition: 0.3s; text-align: left;
        }
        .sidebar a:hover { background: #333; color: #FFD700; }
        .sidebar i { font-size: 26px; margin-right: 10px; }
    </style>
</head>
<body class="w3-black">
   
    <!-- Botão do Menu -->
    <span class="menu-btn" id="menuBtn" role="button" aria-label="Abrir menu de navegação">&#9776;</span>
   
    <!-- Menu Sidebar -->
    <nav class="sidebar" id="mySidebar" aria-label="Navegação Principal">
        <a href="javascript:void(0)" onclick="toggleMenu()">✖ Fechar</a>
        <a href="#"><i class="fa fa-home"></i> Início</a>
        <a href="#" class="active-link"><i class="fa fa-laptop"></i> Aprenda</a>
        <a href="#"><i class="fa fa-users"></i> Comunidade</a>
        <a href="#"><i class="fa fa-universal-access"></i> Acessibilidade</a>
    </nav>
   
    <!-- Conteúdo Principal -->
    <div class="w3-padding-large" id="main">
        <header class="w3-container w3-center w3-padding-64">
            <h1 class="w3-jumbo">Aprenda Online</h1>
            <p class="w3-text-grey">Tutoriais, vídeos e materiais educativos para você aprender no seu ritmo.</p>
        </header>
 
        <section class="w3-content w3-center" style="max-width:1000px">
            <h2 class="w3-text-light-grey">Seu Player de Vídeo</h2>
 
            <!-- 1. Player de Vídeo Principal -->
            <div class="card">
                <h3 id="lesson-title">Aula Carregando...</h3>
                <p class="w3-text-grey" id="lesson-description">Clique em uma aula abaixo para começar.</p>
                <div class="video-player-container">
                    <!-- O Iframe será atualizado dinamicamente pelo JavaScript -->
                    <iframe id="videoPlayer"
                        src="https://www.youtube.com/embed/Q0U87tGqZwk?rel=0"
                        allowfullscreen
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                    </iframe>
                </div>
            </div>
 
            <!-- Seção de Conteúdo Relacionado (aparece somente se a aula tiver links) -->
            <div id="related-content-card" class="w3-hide">
                <h4 class="w3-text-white" style="margin-bottom: 10px;">Conteúdo Relacionado (Citado nesta aula)</h4>
                <div id="related-content-grid" class="related-item-grid">
                    <!-- Links dinâmicos de aulas citadas aparecerão aqui -->
                </div>
            </div>
 
            <!-- 2. Módulos do Curso -->
            <h2 class="w3-text-light-grey w3-padding-32">Explore todos os Módulos</h2>
            <div id="modules-container" class="lesson-list-grid">
                <!-- Conteúdo gerado pelo JavaScript -->
            </div>
           
        </section>
       
        <footer class="w3-center w3-padding-32 w3-text-grey w3-xlarge">
            <p class="w3-small">© 2024 Conecta-Fácil. Todos os direitos reservados.</p>
        </footer>
    </div>
   
    <!-- V Libras Plugin para acessibilidade -->
    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper></div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script> new window.VLibras.Widget('https://vlibras.gov.br/app'); </script>
 
    <script>
        // Array com os dados das aulas. O 'youtubeId' é o código que faz o vídeo aparecer.
        // 'relatedLessons' lista os IDs de outras aulas citadas, fazendo os vídeos relacionados aparecerem.
        const courseData = [
            // MÓDULO 1: Primeiros Passos e Segurança
            { id: 1, module: "Módulo 1", title: "Conhecendo seu Dispositivo (Celular Básico)", description: "Aprenda a ligar, desligar e usar mouse, teclado ou tela touch.", level: "Iniciante", youtubeId: "Q0U87tGqZwk", relatedLessons: [3, 2] },
            { id: 2, module: "Módulo 1", title: "Apps, Arquivos e Pastas (Organização)", description: "O que são e como organizar seus aplicativos e documentos digitais.", level: "Iniciante", youtubeId: "F4n_Ie5z160", relatedLessons: [1, 7] },
            { id: 3, module: "Módulo 1", title: "Criando Senhas Seguras e 2FA", description: "Dicas essenciais para proteger suas informações online com senhas fortes.", level: "Iniciante", youtubeId: "64kX4bY_u7U", relatedLessons: [4, 8] },
           
            // MÓDULO 2: Comunicação Essencial
            { id: 4, module: "Módulo 2", title: "Dominando o E-mail (Gmail Básico)", description: "Crie sua conta, envie anexos e entenda a caixa de entrada.", level: "Básico", youtubeId: "v-87WqQ9F0U", relatedLessons: [3, 5] },
            { id: 5, module: "Módulo 2", title: "O Básico do WhatsApp (Mensagens e Áudios)", description: "Aprenda a usar a ferramenta de comunicação mais popular do Brasil.", level: "Básico", youtubeId: "CPd_sL5-waI", relatedLessons: [4, 6] },
            { id: 6, module: "Módulo 2", title: "Videochamadas com a Família (Google Meet)", description: "Como fazer chamadas de vídeo em diferentes aplicativos.", level: "Básico", youtubeId: "M2Q1b_f1c1Y", relatedLessons: [1, 5] },
           
            // MÓDULO 3: Serviços e Cidadania Digital
            { id: 7, module: "Módulo 3", title: "Pesquisa Eficaz (Google)", description: "Aprenda a encontrar o que procura e identificar informações confiáveis.", level: "Intermediário", youtubeId: "c2tqR7m003o", relatedLessons: [2, 9] },
            { id: 8, module: "Módulo 3", title: "Bancos e Contas Online com Segurança", description: "Como pagar boletos e usar aplicativos de banco de forma segura.", level: "Intermediário", youtubeId: "4bZ7A_9i7tU", relatedLessons: [3, 9] },
            { id: 9, module: "Módulo 3", title: "Acessando Serviços do Governo (Gov.br)", description: "Consulta de documentos, agendamentos e mais serviços públicos.", level: "Intermediário", youtubeId: "U3S9kS4d3sE", relatedLessons: [7, 8] }
        ];
 
        let currentLessonId = 1;
 
        // Função principal que gera o menu de aulas na página
        function renderModules() {
            const container = document.getElementById('modules-container');
            container.innerHTML = '';
           
            // 1. Agrupa as aulas por módulo (Módulo 1, Módulo 2, etc.)
            const modulesMap = courseData.reduce((acc, lesson) => {
                if (!acc[lesson.module]) {
                    acc[lesson.module] = [];
                }
                acc[lesson.module].push(lesson);
                return acc;
            }, {});
 
            // 2. Cria o bloco HTML para cada módulo
            for (const moduleName in modulesMap) {
                const moduleDiv = document.createElement('div');
                moduleDiv.className = 'module-block';
               
                const title = document.createElement('h3');
                title.textContent = moduleName;
                moduleDiv.appendChild(title);
               
                // 3. Adiciona os links das aulas dentro do bloco
                modulesMap[moduleName].forEach(lesson => {
                    const lessonLink = document.createElement('a');
                    lessonLink.href = 'javascript:void(0)';
                    lessonLink.className = 'lesson-item';
                    lessonLink.setAttribute('data-id', lesson.id);
                    // Adiciona o evento de clique para carregar o vídeo
                    lessonLink.onclick = () => loadLesson(lesson.id);
                    lessonLink.innerHTML = `
                        <strong>Aula ${lesson.id}: ${lesson.title}</strong>
                        <small>Nível: ${lesson.level} - ${lesson.description}</small>
                    `;
                    moduleDiv.appendChild(lessonLink);
                });
               
                container.appendChild(moduleDiv);
            }
           
            // Carrega a primeira aula ao terminar de montar o menu
            loadLesson(currentLessonId);
        }
 
        // Função que carrega o vídeo no player principal E o conteúdo relacionado
        function loadLesson(id) {
            currentLessonId = id;
            const lesson = courseData.find(l => l.id === id);
           
            if (lesson) {
                // [A] ATUALIZA O PLAYER PRINCIPAL
                // A linha abaixo é a chave para carregar o vídeo
                document.getElementById('videoPlayer').src = `https://www.youtube.com/embed/${lesson.youtubeId}?rel=0&autoplay=1`;
               
                document.getElementById('lesson-title').textContent = `Aula ${lesson.id}: ${lesson.title}`;
                document.getElementById('lesson-description').textContent = `${lesson.description} (${lesson.level})`;
 
                // Atualiza o destaque visual (active class)
                document.querySelectorAll('.lesson-item').forEach(item => {
                    item.classList.remove('active');
                    if (parseInt(item.getAttribute('data-id')) === id) {
                        item.classList.add('active');
                    }
                });
 
                // [B] ATUALIZA O CONTEÚDO RELACIONADO
                const relatedContainer = document.getElementById('related-content-grid');
                const relatedCard = document.getElementById('related-content-card');
                relatedContainer.innerHTML = '';
 
                if (lesson.relatedLessons && lesson.relatedLessons.length > 0) {
                    relatedCard.classList.remove('w3-hide');
                    lesson.relatedLessons.forEach(relatedId => {
                        const relatedLesson = courseData.find(l => l.id === relatedId);
                        if (relatedLesson) {
                            const link = document.createElement('a');
                            link.href = 'javascript:void(0)';
                            link.className = 'related-lesson-item';
                            // Clicar no related link carrega o vídeo
                            link.onclick = () => loadLesson(relatedId);
                            link.innerHTML = `
                                <strong>${relatedLesson.module} - Aula ${relatedLesson.id}</strong>
                                <small>${relatedLesson.title}</small>
                            `;
                            relatedContainer.appendChild(link);
                        }
                    });
                } else {
                    relatedCard.classList.add('w3-hide'); // Esconde se não houver conteúdo relacionado
                }
 
                // Rola para o topo do player
                document.getElementById('main').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
       
        // Função para alternar o menu lateral
        function toggleMenu() {
            const sidebar = document.getElementById("mySidebar");
            const btn = document.getElementById("menuBtn");
            sidebar.classList.toggle("open");
            btn.classList.toggle("active");
           
            if (sidebar.classList.contains("open")) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }
        document.getElementById("menuBtn").addEventListener("click", toggleMenu);
 
        // Inicialização: Renderiza os módulos e carrega a primeira aula
        window.onload = renderModules;
    </script>
</body>
</html>
 