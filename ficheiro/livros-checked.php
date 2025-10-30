<?php
// Carregar configuração do banco de dados
require_once '../config/database.php';

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
    $pdo->exec("SET NAMES 'utf8'");
} catch (Exception $e) {
    error_log("Erro ao acessar o banco de dados: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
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

// Debug temporário - remover em produção
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "ID do livro: $livro_id\n";
    echo "Idioma: $idioma\n";
    echo "Livro encontrado: " . (isset($livro) ? 'Sim' : 'Não') . "\n";
    if (isset($livro)) {
        print_r($livro);
    }
    echo "Total de subtítulos: " . count($subtitulos) . "\n";
    if (!empty($subtitulos)) {
        print_r(array_slice($subtitulos, 0, 2));
    }
    echo "</pre>";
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
        font-family: 'Roboto', sans-serif; /* Mantém Roboto como a fonte padrão */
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
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
    }

    .navbar-nav {
        margin-left: auto;
    }

    .navbar-nav .nav-link {
        color: #fff;
        font-size: 12px;
        padding: 0 10px;
        transition: color 0.3s ease;
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
    }

    .navbar-nav .nav-link:hover {
        color: #ffd700;
    }

    .navbar-nav .nav-item {
        margin-left: 10px;
    }

    .navbar-nav > a > img {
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
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
    }

    .book-details small {
        display: block;
        color: blue;
        font-size: 12px;
        margin-top: -19px;
        font-weight: 500;
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
    }

    .chapter-title {
        color: #007bff;
        font-weight: 700;
        font-size: 22px;
        margin: 20px 0;
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
    }

    .content {
        font-size: 17px;
        color: #555;
        padding: 15px;
        background: #f1f3f5;
        border-left: 6px solid #007bff;
        border-radius: 8px;
        line-height: 0.9;
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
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
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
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
        
        font-family: 'Roboto', sans-serif; /* Uniformiza a fonte */
        font-size: 18px;
        color: #333;

        
        
        line-height: 1.6; /* Espaçamento entre linhas */
    margin-bottom: 1em; /* Margem inferior */
    word-break: break-word; /* Quebra de palavras longa */
    margin-top: 0.5em; /* Margem superior para parágrafos */
       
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
    
    /* Estilos específicos para mobile */
/* Estilos específicos para mobile */
@media (max-width: 768px) {
    p {
        margin-bottom: 0.5em; /* Reduzir margem inferior */
        margin-top: 0.5em; /* Margem superior para parágrafos */
        word-wrap: break-word; /* Permitir quebra de palavras longas */
        line-height: 1.4; /* Ajustar o espaçamento entre linhas */
    }
}

/* Estilos específicos para tablets (481px a 768px) */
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
    }  }
    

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
<a class="navbar-brand" href="../index.php?lang=<?php echo isset($_GET['idioma']) ? $_GET['idioma'] : 'default'; ?>#livros_disponiveis" style="tex-decoration: none;">
           <i class="fas fa-book"></i>
           <?php 
              if(isset($_GET['idioma']) && $_GET['idioma'] == 'en'){  echo 'Select Book'; 
               } else { 
         echo 'Selecionar Livro'; 
           } 
           ?>  
</a>
     <div class="navbar-nav" id="idiomas">
            <a href="livros-checked.php?id=<?php echo $livro_id; ?>&pagina=<?php echo $pagina_atual; ?>&idioma=en" class="nav-link">
                <img src="bandeiras/UK.png" alt="Inglês" title="Inglês"> English
            </a>
            <a href="livros-checked.php?id=<?php echo $livro_id; ?>&pagina=<?php echo $pagina_atual; ?>&idioma=pt" class="nav-link">
                <img src="bandeiras/portugal.gif" alt="Português" title="Português">Português
            </a>
        </div>
    </nav>

    <div class="container">
        <!-- Exibir capa e detalhes do livro -->
        <?php if ($is_primeira_pagina): ?>
            <div class="book-details">
             <h4 style="text-transform: uppercase;"><?php echo htmlspecialchars($livro['titulo_' . $idioma] ?? 'Título não disponível'); ?></h4>
                <small style="font-size:10pt;">ISBN: <?php echo htmlspecialchars($livro['isbn'] ?? 'ISBN não disponível'); ?></small>
            </div>
            <hr>
        <?php endif; ?>

        <!-- Exibir subtítulo e conteúdo -->
        <?php if (!empty($subtitulos_pagina)): ?>
            <?php foreach ($subtitulos_pagina as $subtitulo): ?>
                <h4 class="chapter-title"><?php echo strtoupper(htmlspecialchars($subtitulo['subtitulo'])); ?></h4>
                <?php
                // Obter textos relacionados ao subtítulo com base no idioma
                $textos_stmt = $pdo->prepare("SELECT * FROM textos WHERE subtitulo_id = ?");
                $textos_stmt->execute([$subtitulo['id']]);
                $textos = $textos_stmt->fetchAll(PDO::FETCH_ASSOC);


                
                foreach ($textos as $texto):
                    // Exibir o título no idioma correto com a primeira letra em maiúscula
                    echo "<h6 style='color:blue;'>".mb_strtoupper(exibirConteudo($livro['titulo_' . $idioma] ?? 'Conteúdo não disponível'), 'UTF-8')."</h6>";
                
                    // Extrair o conteúdo diretamente da base de dados (preservando tags HTML)
                    $conteudo = exibirConteudo($texto['conteudo_' . $idioma] ?? 'Conteúdo não disponível');
                
                    // Usar um flag para indicar se a primeira letra já foi encontrada
                    $primeiraLetraEncontrada = false;
                
                    // Aplicar a formatação na primeira letra visível, ignorando as tags HTML
                    $conteudoComNegrito = preg_replace_callback(
                        '/(<[^>]+>|[^<]+)/', // Captura tanto as tags HTML quanto o texto
                        function ($matches) use (&$primeiraLetraEncontrada) {
                            // Se o match for uma tag HTML, retorna ela sem modificação
                            if (isset($matches[1]) && strpos($matches[1], '<') === 0) {
                                return $matches[1]; // Retorna a tag HTML sem alterações
                            }
                
                            // Caso contrário, é um texto
                            if (!$primeiraLetraEncontrada) {
                                // Se ainda não encontrou a primeira letra visível
                                $primeiraLetra = mb_substr($matches[0], 0, 1, 'UTF-8'); // Captura a primeira letra
                                $restoDoTexto = mb_substr($matches[0], 1, null, 'UTF-8'); // Captura o restante do texto
                                $primeiraLetraEncontrada = true; // Marca que a primeira letra já foi processada
                                // Retorna a primeira letra em negrito, aumentada, e o restante do texto
                                return "<strong style='font-size: 1.5em;'>" . $primeiraLetra . "</strong>" . $restoDoTexto; // Ajuste o tamanho conforme necessário
                            }
                
                            // Retorna o texto original se já encontrou a primeira letra
                            return $matches[0];
                        },
                        $conteudo
                    );
                
                    // Exibir o conteúdo com a primeira letra negritada e as tags HTML preservadas
                    echo $conteudoComNegrito;
                
                endforeach;
                


                ?>
            <?php endforeach; ?>
    <!-- Paginação -->
<div class="pagination">
    <!-- Botão Anterior -->
    <?php if ($pagina_atual > 1): ?>
        <a href="livros-checked.php?id=<?php echo $livro_id; ?>&pagina=<?php echo $pagina_atual - 1; ?>&idioma=<?php echo $idioma; ?>">
            <?php echo ($idioma === 'pt') ? 'Anterior' : 'Prev'; ?>
        </a>
    <?php else: ?>
        <a class="disabled">
            <?php echo ($idioma === 'pt') ? 'Anterior' : 'Prev'; ?>
        </a>
    <?php endif; ?>

    <!-- Exibição da Página Atual -->
    <span><?php echo ($idioma === 'pt') ? 'Página' : 'Page'; ?> <?php echo $pagina_atual; ?> <?php echo ($idioma === 'pt') ? 'de' : 'of'; ?> <?php echo $total_paginas; ?></span>

    <!-- Botão Seguinte -->
    <?php if ($pagina_atual < $total_paginas): ?>
        <a href="livros-checked.php?id=<?php echo $livro_id; ?>&pagina=<?php echo $pagina_atual + 1; ?>&idioma=<?php echo $idioma; ?>">
            <?php echo ($idioma === 'pt') ? 'Seguinte' : 'Next'; ?>
        </a>
    <?php else: ?>
        <a class="disabled">
            <?php echo ($idioma === 'pt') ? 'Seguinte' : 'Next'; ?>
        </a>
    <?php endif; ?>
</div>

<?php else: ?>
    <p>Nenhum subtítulo disponível para este livro.</p>
<?php endif; ?>

<hr>
<?php
		// Definir o idioma com base em uma variável (pode ser $_GET, $_SESSION, ou outras formas de determinar o idioma)
		$lang = isset($_GET['idioma']) ? $_GET['idioma'] : 'pt'; // O padrão é 'pt' (português)

		// Definir o texto do botão com base no idioma
		if ($lang == 'en') {
			$buttonText = 'Play';
			$buttonTitle = 'Play';
		} else {
			$buttonText = 'Reproduzir';
			$buttonTitle = 'Reproduzir';
		}
		?>

		<button id="playPauseButton" onclick="togglePlayPause()" style="padding: 12px 24px; font-size: 16px; background-color: #1DB954; color: #fff; border: none; border-radius: 50px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
			<i id="playPauseIcon" class="fas fa-play"></i>
			<span><?php echo $buttonText; ?></span>
		</button>
		<hr>

		<audio id="audioPlayer" style="display: none;"></audio>

		<script>
			const musicas = [
				"musicas/1.mp3",
				"musicas/2.mp3",
				"musicas/3.mp3"
			];

			const audioPlayer = document.getElementById('audioPlayer');
			const playPauseButton = document.getElementById("playPauseButton");
			const playPauseIcon = document.getElementById("playPauseIcon");

			// Recupera o índice da faixa, o tempo de reprodução e o status de reprodução do `localStorage`
			let currentTrack = localStorage.getItem('currentTrack') ? parseInt(localStorage.getItem('currentTrack')) : 0;
			let currentTime = localStorage.getItem('currentTime') ? parseFloat(localStorage.getItem('currentTime')) : 0;
			let isPlaying = localStorage.getItem('isPlaying') === 'true';

			// Configura a música e o tempo de início
			audioPlayer.src = musicas[currentTrack];
			audioPlayer.currentTime = currentTime;

			// Reproduz a próxima faixa ao término da atual
			function playNextTrack() {
				currentTrack = (currentTrack + 1) % musicas.length;
				localStorage.setItem('currentTrack', currentTrack);
				audioPlayer.src = musicas[currentTrack];
				audioPlayer.currentTime = 0;
				audioPlayer.play();
				updateButtonState(true);
			}

			// Evento para reproduzir a próxima faixa ao término da atual
			audioPlayer.addEventListener('ended', playNextTrack);

			// Salva o tempo atual da música e o status de reprodução no `localStorage`
			audioPlayer.addEventListener('timeupdate', () => {
				localStorage.setItem('currentTime', audioPlayer.currentTime);
			});

			audioPlayer.addEventListener('play', () => {
				localStorage.setItem('isPlaying', 'true');
			});

			audioPlayer.addEventListener('pause', () => {
				localStorage.setItem('isPlaying', 'false');
			});

			// Atualiza o estado do botão (Play/Pause)
			function updateButtonState(isPlaying) {
				const lang = '<?php echo $lang; ?>'; // Passa a variável de idioma para o JS

				// Definir os textos de acordo com o idioma
				const buttonText = (lang === 'en') ? 'Play' : 'Reproduzir';
				playPauseButton.querySelector("span").innerText = isPlaying ? (lang === 'en' ? 'Pause' : 'Pausar') : buttonText;
				playPauseIcon.className = isPlaying ? "fas fa-pause" : "fas fa-play";
			}

			// Função para alternar entre play e pause
			function togglePlayPause() {
				if (audioPlayer.paused) {
					audioPlayer.play();
					updateButtonState(true);
				} else {
					audioPlayer.pause();
					updateButtonState(false);
				}
			}

			// Ao carregar a página, restaura o estado do áudio e do botão
			window.addEventListener("load", () => {
				audioPlayer.src = musicas[currentTrack];
				audioPlayer.currentTime = currentTime;

				// Retoma a reprodução se a música estava tocando antes da atualização
				if (isPlaying) {
					audioPlayer.play();
				}

				// Define o estado do botão com base no status de reprodução
				updateButtonState(isPlaying);
			});
		</script>
		</div>
	



</body>
</html>
