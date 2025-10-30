<?php
// Conectar ao banco de dados
// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Obter o ID do livro da URL
$livro_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$livro_id) {
    die("ID de livro inválido.");
}

// Obter o idioma da URL (padrão para 'pt')
$idioma = filter_input(INPUT_GET, 'idioma', FILTER_SANITIZE_STRING) ?: 'pt';

// Obter detalhes do livro
$livro_stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$livro_stmt->execute([$livro_id]);
$livro = $livro_stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}

// Obter subtítulos relacionados ao livro
$subtitulos_stmt = $pdo->prepare("SELECT * FROM subtitulos WHERE livro_id = ?");
$subtitulos_stmt->execute([$livro_id]);
$subtitulos = $subtitulos_stmt->fetchAll(PDO::FETCH_ASSOC);

// Função para exibir conteúdo com <p> e ajuste de espaçamento
function exibirConteudo($conteudo) {
    $conteudo = htmlspecialchars_decode($conteudo, ENT_QUOTES);
    $conteudo = preg_replace('/\n+/', '</p><p>', $conteudo);
    return '<p>' . trim($conteudo) . '</p>';
}

// Paginação
$pagina_atual = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT) ?: 1;
$itens_por_pagina = 1; // Um subtítulo por página
$total_subtitulos = count($subtitulos);
$total_paginas = ceil($total_subtitulos / $itens_por_pagina);
$inicio = ($pagina_atual - 1) * $itens_por_pagina;
$subtitulos_pagina = array_slice($subtitulos, $inicio, $itens_por_pagina);

// Verificar se é a primeira página
$is_primeira_pagina = ($pagina_atual == 1);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Painel de Leitura - <?php echo htmlspecialchars($livro['titulo_' . $idioma] ?? 'Título não disponível'); ?></title>
    <style>
      
        body {
            background: #f7f9fc;
            font-family: 'Roboto', sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            
        }

        .navbar {
            background: #007bff;
            padding: 10px;
            position: fixed; /* Torna o menu fixo */
            top: 0;
            width: 100%;
            z-index: 1030; /* Certifica-se de que o menu está acima do conteúdo */
        }

        .navbar-brand {
            font-size: 16px;
            color: #fff;
            font-weight: 700;
        }

        .navbar-nav {
            margin-left: auto;
        }

        .navbar-nav .nav-link {
            color: #fff;
            font-size: 12px;
            padding: 0 10px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #ffd700;
        }

        .navbar-nav .nav-item {
            margin-left: 10px;
        }

        .navbar-nav>a> img {
            width: 25px; /* Ajusta o tamanho das bandeiras */
            height: 20px;
            border-radius: 3px;
            vertical-align: middle;
            margin-right: 5px; /* Espaço entre as bandeiras */
            justify-items: stretch;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .book-cover {
            text-align: center;
            margin-bottom: 20px;
            display: <?php echo $is_primeira_pagina ? 'block' : 'none'; ?>; /* Exibir a capa somente na primeira página */
        }

        .book-cover img {
            max-width: 40%; /* Ajusta o tamanho da capa */
            height: auto;
            border: 2px solid #ddd;
        }

        .book-details {
            text-align: center;
            margin-bottom: 25px;
            display: <?php echo $is_primeira_pagina ? 'block' : 'none'; ?>; /* Exibir detalhes do livro somente na primeira página */
        }

        .book-details h2 {
            font-size: 26px;
            color: #333;
            margin: 15px 0;
            font-weight: 700;
        }

        .book-details small {
            display: block;
            color: blue;
            font-size: 12px;
            margin-top: -19px;
            font-weight: 500;
        }

        .chapter-title {
            color: #007bff;
            font-weight: 700;
            font-size: 22px;
            margin: 20px 0;
        }

        .content {
            font-size: 17px;
            color: #555;
            padding: 15px;
            background: #f1f3f5;
            border-left: 6px solid #007bff;
            border-radius: 8px;
            line-height: 0.9;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .pagination a {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 18px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .pagination a:hover {
            background-color: #0056b3;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .pagination .disabled {
            background-color: #ddd;
            pointer-events: none;
            opacity: 0.7;
        }

        .pagination a:focus {
            outline: none;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.5);
        }
        
        #idiomas {
            float: right;
            margin-right: 16px;
        }
        
        p {
            line-height: 1; /* Espaçamento de linha padrão para uma leitura confortável */
            font-family: 'Times New Roman', serif;
            font-size: 16px;
            color: #333;
            margin-bottom: 16px; /* Espaço entre parágrafos */
        }

        .primeira-letra {
    font-size: 1.5em; /* Aumenta o tamanho da primeira letra */
    line-height: 1; /* Ajusta a altura da linha para centralizar melhor */
    display: inline-block; /* Garante que o espaçamento se comporte corretamente */
}

        @media (max-width: 480px) {
            p {
                line-height: 0.7rem; /* Um pouco mais de espaço entre as linhas em telas pequenas */
                font-size: 14px; /* Ajusta o tamanho da fonte para melhor legibilidade em dispositivos móveis */
            }
        }

        /* Responsividade para telas muito pequenas (telefones) */
        @media (max-width: 480px) {
            .book-cover img {
                max-width: 90%; /* Ajusta o tamanho da capa */
                height: auto;
                margin-top: 10px;
            }

            .book-details h2 {
                font-size: 20px; /* Reduz o tamanho da fonte */
            }

            .book-details small {
                font-size: 10px; /* Reduz o tamanho do subtítulo */
            }

            .content {
                font-size: 14px; /* Reduz o tamanho do conteúdo para telas pequenas */
                padding: 10px;
            }

            .chapter-title {
                font-size: 18px;
            }

            .pagination a {
                font-size: 14px;
                padding: 8px 15px;
            }
        }

        /* Responsividade para tablets em modo retrato */
        @media (min-width: 481px) and (max-width: 768px) {
            .book-cover img {
                max-width: 60%; /* Ajusta o tamanho da capa */
                height: auto;
                margin-top: 5px;
            }

            .book-details h2 {
                font-size: 22px; /* Ajusta o tamanho do título do livro */
            }

            .book-details small {
                font-size: 12px; /* Ajusta o tamanho do subtítulo */
            }

            .content {
                font-size: 15px; /* Ajusta o tamanho do texto */
                padding: 12px;
            }

            .pagination a {
                font-size: 16px; /* Ajusta o tamanho da fonte para botões de paginação */
                padding: 10px 20px;
            }
        }

        /* Responsividade para tablets em modo paisagem */
        @media (min-width: 769px) and (max-width: 1024px) {
            .book-cover img {
                max-width: 50%; /* Ajusta o tamanho da capa */
                height: auto;
                margin-top: 2px;
            }

            .content {
                font-size: 15px; /* Ajusta o tamanho do texto */
            }

            .pagination a {
                font-size: 18px; /* Ajusta o tamanho da fonte para botões de paginação */
                padding: 12px 22px;
            }
        }
    </style>
</head>
<body>
    <!-- Menu de Navegação -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <a class="navbar-brand" href="../index.php#livros_disponiveis" style="text-decoration: none;">
           <i class="fas fa-book"></i>
           <?php 
              if(isset($_GET['idioma']) && $_GET['idioma'] == 'en'){  echo 'Select Book'; 
               } else { 
         echo 'Selecionar Livro'; 
           } 
           ?>  
</a>
     <div class="navbar-nav" id="idiomas">
            <a href="livros.php?id=<?php echo $livro_id; ?>&pagina=<?php echo $pagina_atual; ?>&idioma=en" class="nav-link">
                <img src="bandeiras/UK.png" alt="Inglês" title="Inglês"> English
            </a>
            <a href="livros.php?id=<?php echo $livro_id; ?>&pagina=<?php echo $pagina_atual; ?>&idioma=pt" class="nav-link">
                <img src="bandeiras/portugal.gif" alt="Português" title="Português">Português
            </a>
        </div>
    </nav>

    <div class="container">
    <!-- Exibir capa e detalhes do livro -->
    <?php if ($is_primeira_pagina): ?>
        <div class="book-details">
            <h4><?php echo strtoupper(htmlspecialchars($livro['titulo_' . $idioma] ?? 'Título não disponível')); ?></h4>
            <small>ISBN: <?php echo htmlspecialchars($livro['isbn'] ?? 'ISBN não disponível'); ?></small>
        </div>
        <hr>
    <?php endif; ?>

  <!-- Exibir subtítulo e conteúdo -->
<?php if (!empty($subtitulos_pagina)): ?>
    <?php foreach ($subtitulos_pagina as $subtitulo): ?>
        <?php
            echo "<h6 style='color:blue;'>".mb_strtoupper(exibirConteudo($livro['titulo_' . $idioma] ?? 'Conteúdo não disponível'), 'UTF-8')."</h6>";

            // Obter textos relacionados ao subtítulo com base no idioma
            $textos_stmt = $pdo->prepare("SELECT * FROM textos WHERE subtitulo_id = ?");
            $textos_stmt->execute([$subtitulo['id']]);
            $textos = $textos_stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($textos)): // Verifica se há textos disponíveis
                foreach ($textos as $texto):
                    // Decodificar o HTML para garantir que as tags sejam interpretadas corretamente
                    $conteudo = htmlspecialchars_decode($texto['conteudo_' . $idioma] ?? 'Conteúdo não disponível');

                    // Remover espaços em branco no início do conteúdo
                    $conteudo = ltrim($conteudo);

                    // Aplicar negrito apenas na primeira letra visível, mantendo o HTML intacto
                    if (preg_match('/^(\s*<[^>]+>)*(\w)/u', $conteudo, $matches)) {
                        // $matches[1] são as tags HTML iniciais (se houver)
                        // $matches[2] é a primeira letra visível (ignora as tags HTML)
                        $conteudo = preg_replace('/^(\s*<[^>]+>)*(\w)/u', '$1<span class="primeira-letra"><strong>$2</strong></span>', $conteudo, 1);
                    }

                    // Exibir o conteúdo final com a primeira letra em negrito
                    echo $conteudo;

                endforeach;
            else:
                echo '<p>Nenhum conteúdo disponível para este subtítulo.</p>';
            endif;
        ?>
    <?php endforeach; ?>
<?php else: ?>
    <p>Nenhum subtítulo disponível para este livro.</p>
<?php endif; ?>


    <!-- Paginação -->
    <?php
    // Verificar se 'confirmacao' está definida e se é igual a 'true'
    $verificador_pagamentos = filter_input(INPUT_GET, 'confirmacao', FILTER_VALIDATE_BOOLEAN);

    // Definir o total de páginas baseado na confirmação de pagamentos
    $total_paginas = $verificador_pagamentos ? $total_paginas : min(6, $total_paginas);
    ?>
    <div class="pagination">
        <!-- Botão Anterior -->
        <a href="<?php echo $pagina_atual > 1 ? "livros.php?id=$livro_id&pagina=" . ($pagina_atual - 1) . "&idioma=$idioma&confirmacao=$verificador_pagamentos" : '#'; ?>" 
           class="<?php echo $pagina_atual > 1 ? '' : 'disabled'; ?>">
            <?php echo ($idioma === 'pt') ? 'Anterior' : 'Prev'; ?>
        </a>

        <!-- Botão Seguinte -->
        <a href="<?php echo $pagina_atual < $total_paginas ? "livros.php?id=$livro_id&pagina=" . ($pagina_atual + 1) . "&idioma=$idioma&confirmacao=$verificador_pagamentos" : '#'; ?>" 
           class="<?php echo $pagina_atual < $total_paginas ? '' : 'disabled'; ?>">
            <?php echo ($idioma === 'pt') ? 'Seguinte' : 'Next'; ?>
        </a>
    </div>
</div>
<hr>
<button id="playPauseButton" onclick="togglePlayPause()" style="padding: 8px 16px; font-size: 14px; background-color: #fff; color: #000; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
    <i id="playPauseIcon" class="fas fa-play" style="margin-right: 8px;"></i> Reproduzir Música
</button>

<!-- Audio Player -->
<button id="playPauseButton" onclick="togglePlayPause()" style="padding: 8px 16px; font-size: 14px; background-color: #fff; color: #000; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
    <i id="playPauseIcon" class="fas fa-play" style="margin-right: 8px;"></i> Reproduzir Música
</button>

<!-- Audio Player -->
<audio id="audioPlayer" loop style="display: none;"></audio>

<script>
    const musicas = [
        "musicas/1.mp3", 
        "musicas/2.mp3"
    ];

    const audioPlayer = document.getElementById('audioPlayer');
    const playPauseButton = document.getElementById("playPauseButton");
    const playPauseIcon = document.getElementById("playPauseIcon");

    let currentTrack = localStorage.getItem('currentTrack') ? parseInt(localStorage.getItem('currentTrack')) : 0;
    let currentTime = localStorage.getItem('currentTime') ? parseFloat(localStorage.getItem('currentTime')) : 0;

    // Configura a música e o tempo inicial
    audioPlayer.src = musicas[currentTrack];
    audioPlayer.currentTime = currentTime;

    // Função para tocar a próxima música
    function playNextTrack() {
        currentTrack = (currentTrack + 1) % musicas.length;
        localStorage.setItem('currentTrack', currentTrack);
        audioPlayer.src = musicas[currentTrack];
        audioPlayer.currentTime = 0;
        audioPlayer.play()
            .then(() => {
                console.log(`Tocando: ${musicas[currentTrack]}`);
                playPauseButton.innerText = "Pausar Música";
                playPauseIcon.className = "fas fa-pause";
            })
            .catch(error => {
                console.error("Erro ao tentar tocar a música:", error);
            });
    }

    // Evento que dispara quando a música termina
    audioPlayer.addEventListener('ended', playNextTrack);

    // Armazena o tempo atual da música no localStorage
    audioPlayer.addEventListener('timeupdate', () => {
        localStorage.setItem('currentTime', audioPlayer.currentTime);
    });

    // Função para pausar ou reproduzir a música
    function togglePlayPause() {
        if (audioPlayer.paused) {
            audioPlayer.play()
                .then(() => {
                    playPauseButton.innerText = "Pausar Música";
                    playPauseIcon.className = "fas fa-pause";
                    console.log("Música iniciada com sucesso.");
                })
                .catch(error => {
                    console.error("Erro ao tentar tocar a música:", error);
                });
        } else {
            audioPlayer.pause();
            playPauseButton.innerText = "Reproduzir Música";
            playPauseIcon.className = "fas fa-play";
            console.log("Música pausada.");
        }
    }

    // Verifica e atualiza o botão de acordo com o estado atual do áudio
    window.addEventListener("load", () => {
        if (!audioPlayer.paused) {
            playPauseButton.innerText = "Pausar Música";
            playPauseIcon.className = "fas fa-pause";
        } else {
            playPauseButton.innerText = "Reproduzir Música";
            playPauseIcon.className = "fas fa-play";
        }
    });

    // Mensagem de diagnóstico ao carregar o áudio
    audioPlayer.addEventListener("canplaythrough", () => {
        console.log("O áudio está pronto para tocar:", musicas[currentTrack]);
    });

    audioPlayer.play().catch(error => {
        console.log("A música não pôde ser reproduzida automaticamente:", error);
    });
</script>


      
</body>
</html>
