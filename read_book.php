<?php
/**
 * Ler Livro - Visualizador de Conteúdo com Paginação
 * Página para ler livros pagos online usando conteúdo do banco
 */

session_start();

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';
require_once 'user_functions.php';

$idioma = $_SESSION['idioma'] ?? 'pt';

// Obter ID do livro (GET na primeira carga, depois sessão)
$livro_id = null;

if (isset($_GET['id'])) {
    // Primeira carga - obter ID do GET e salvar na sessão
    $livro_id = (int)$_GET['id'];
    $_SESSION['reading_book_id'] = $livro_id;
} elseif (isset($_SESSION['reading_book_id'])) {
    // Navegação - usar ID da sessão
    $livro_id = $_SESSION['reading_book_id'];
} else {
    // Sem ID - redirecionar para biblioteca
    header('Location: minha_biblioteca.php');
    exit();
}

// Verificar se o usuário pagou pelo livro
$usuario_pagou = usuarioPagouLivro($_SESSION['usuario_id'], $livro_id);
error_log("read_book.php - livro_id: $livro_id, usuario_id: " . $_SESSION['usuario_id'] . ", pagou: $usuario_pagou");

if (!$usuario_pagou) {
    header('Location: book-details.php?id=' . $livro_id);
    exit();
}

// Buscar dados do livro e conteúdo
try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
    
    // Buscar livro
    $stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
    $stmt->execute([$livro_id]);
    $livro = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$livro) {
        header('Location: minha_biblioteca.php');
        exit();
    }
    
    // Buscar subtítulos e textos relacionados
    $stmt = $pdo->prepare("
        SELECT s.*, t.*
        FROM subtitulos s
        LEFT JOIN textos t ON s.id = t.subtitulo_id
        WHERE s.livro_id = ?
        ORDER BY s.pagina_inicial ASC, t.pagina ASC
    ");
    $stmt->execute([$livro_id]);
    $conteudo_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Organizar conteúdo por subtítulo
    $conteudo = [];
    foreach ($conteudo_raw as $row) {
        $subtitulo_id = $row['id'];
        if (!isset($conteudo[$subtitulo_id])) {
            $conteudo[$subtitulo_id] = [
                'subtitulo_pt' => $row['subtitulo_pt'] ?? $row['subtitulo'],
                'subtitulo_en' => $row['subtitulo_en'],
                'textos' => []
            ];
        }
        if ($row['subtitulo_id']) {
            $conteudo[$subtitulo_id]['textos'][] = [
                'conteudo_pt' => $row['conteudo_pt'],
                'conteudo_en' => $row['conteudo_en']
            ];
        }
    }
    
    // Paginação: 1 subtítulo por página
    $pagina_atual = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
    $conteudo_array = array_values($conteudo);
    $total_paginas = count($conteudo_array);
    
    if ($pagina_atual > $total_paginas) {
        $pagina_atual = 1;
    }
    
    $pagina_anterior = ($pagina_atual > 1) ? $pagina_atual - 1 : null;
    $pagina_proxima = ($pagina_atual < $total_paginas) ? $pagina_atual + 1 : null;
    
    // Conteúdo da página atual
    $conteudo_pagina = $conteudo_array[$pagina_atual - 1] ?? null;
    
    error_log("read_book.php - livro_id: $livro_id, pagina_atual: $pagina_atual, total_paginas: $total_paginas, conteudo_pagina: " . ($conteudo_pagina ? 'OK' : 'NULL'));
    
} catch (Exception $e) {
    error_log("Erro ao buscar livro: " . $e->getMessage());
    header('Location: minha_biblioteca.php');
    exit();
}

// Textos
$textos = [
    'pt' => [
        'titulo' => 'Ler Livro',
        'voltar' => 'Voltar para Biblioteca',
        'sem_conteudo' => 'Conteúdo não disponível',
        'download_pdf' => 'Download PDF',
        'download_epub' => 'Download EPUB',
        'carregando' => 'Carregando livro...',
        'anterior' => 'Anterior',
        'proxima' => 'Próxima',
        'fim_livro' => 'Fim do Livro',
        'inicio_livro' => 'Início do Livro'
    ],
    'en' => [
        'titulo' => 'Read Book',
        'voltar' => 'Back to Library',
        'sem_conteudo' => 'Content not available',
        'download_pdf' => 'Download PDF',
        'download_epub' => 'Download EPUB',
        'carregando' => 'Loading book...',
        'anterior' => 'Previous',
        'proxima' => 'Next',
        'fim_livro' => 'End of Book',
        'inicio_livro' => 'Beginning of Book'
    ]
];

$t = $textos[$idioma];

// Função para renderizar HTML
function renderHTML($html) {
    // Decodificar entidades HTML
    $html = htmlspecialchars_decode($html, ENT_QUOTES);
    
    // Se já tem tags HTML, retornar como está
    if (strip_tags($html) !== $html) {
        return $html;
    }
    
    // Caso contrário, converter quebras de linha em <p>
    return '<p>' . str_replace(["\r\n", "\r", "\n"], '</p><p>', $html) . '</p>';
}
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['titulo']; ?> - <?php echo $idioma === 'pt' ? htmlspecialchars($livro['titulo_pt']) : htmlspecialchars($livro['titulo_en']); ?> - Ghost Poet</title>
    <link rel="icon" href="logotipo/logotipo.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        .toolbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid rgba(249, 115, 22, 0.2);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .toolbar-title {
            color: #1a1a1a;
            font-weight: 600;
            font-size: 16px;
        }
        
        .toolbar-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            background: #f97316;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn:hover {
            background: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(249, 115, 22, 0.3);
        }
        
        .btn-secondary {
            background: #6b7280;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        .book-content {
            max-width: 700px;
            margin: 40px auto;
            padding: 60px 50px;
            background: white;
            min-height: calc(100vh - 120px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .poem-container {
            text-align: center;
            cursor: pointer;
            min-height: 400px;
        }
        
        .poem-title {
            font-size: 22px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 20px;
        }
        
        .poem-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #f97316, #ea580c);
        }
        
        .poem-content {
            line-height: 1.5;
            font-size: 17px;
            color: #2d3748;
            text-align: center;
            font-style: italic;
        }
        
        .poem-content p {
            margin-bottom: 1.5em;
        }
        
        .poem-content p:last-child {
            margin-bottom: 0;
        }
        
        .book-header {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 40px;
        }
        
        .book-title {
            font-size: 36px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        
        .book-author {
            font-size: 18px;
            color: #6b7280;
            font-style: italic;
        }
        
        .navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 60px;
            padding-top: 30px;
            border-top: 2px solid #e5e7eb;
        }
        
        .nav-btn {
            padding: 12px 24px;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            color: #1a1a1a;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-btn:hover {
            border-color: #f97316;
            background: #f97316;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }
        
        .nav-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        .page-indicator {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }
        
        .empty-message {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }
        
        .empty-icon {
            font-size: 64px;
            color: #d1d5db;
            margin-bottom: 20px;
        }
        
        /* Versos (para poemas) */
        .poem-content p {
            white-space: pre-wrap;
        }
        
        /* Responsivo */
        @media (max-width: 768px) {
            .book-content {
                margin: 20px auto;
                padding: 30px 20px;
            }
            
            .book-title {
                font-size: 24px;
            }
            
            .poem-title {
                font-size: 16px;
                letter-spacing: 1px;
            }
            
            .poem-content {
                font-size: 14px;
                line-height: 1.8;
            }
            
            .poem-content p {
                margin-bottom: 1.5em;
            }
            
            .toolbar {
                flex-wrap: wrap;
                gap: 10px;
                padding: 10px 15px;
            }
            
            .toolbar-title {
                font-size: 14px;
            }
            
            .navigation {
                margin-top: 40px;
                padding-top: 20px;
            }
            
            .nav-btn {
                padding: 8px 14px;
                font-size: 12px;
            }
            
            .page-indicator {
                font-size: 12px;
            }
        }
        
        @media (max-width: 480px) {
            .book-content {
                padding: 20px 15px;
            }
            
            .book-title {
                font-size: 20px;
            }
            
            .poem-title {
                font-size: 14px;
                margin-bottom: 30px;
                padding-bottom: 15px;
            }
            
            .poem-content {
                font-size: 13px;
                line-height: 1.8;
            }
            
            .toolbar-title {
                font-size: 12px;
            }
            
            .nav-btn {
                padding: 6px 12px;
                font-size: 11px;
            }
        }
        
        /* Animações */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .poem-container {
            animation: fadeIn 0.5s ease-out;
        }
        
        .page-indicator {
            transition: all 0.3s;
        }
        
        .page-indicator:hover {
            transform: scale(1.1);
            color: #f97316;
        }
    </style>
</head>
<body>
    <!-- Toolbar -->
    <div class="toolbar">
        <div class="toolbar-title">
            <i class="fas fa-book-open mr-2"></i>
            <?php echo $idioma === 'pt' ? htmlspecialchars($livro['titulo_pt']) : htmlspecialchars($livro['titulo_en']); ?>
        </div>
        <div class="toolbar-actions">
            <a href="minha_biblioteca.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>
                <?php echo $t['voltar']; ?>
            </a>
        </div>
    </div>

    <!-- Conteúdo do Livro -->
    <?php if ($conteudo_pagina): ?>
    <div class="book-content">
        <div class="poem-container">
            <!-- Mostrar título do livro apenas na primeira página -->
            <?php if ($pagina_atual == 1): ?>
            <div class="book-header">
                <h1 class="book-title">
                    <?php echo $idioma === 'pt' ? htmlspecialchars($livro['titulo_pt']) : htmlspecialchars($livro['titulo_en']); ?>
                </h1>
                <?php if (!empty($livro['autor'])): ?>
                <p class="book-author">
                    <?php echo htmlspecialchars($livro['autor']); ?>
                </p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <!-- Título do Poema/Capítulo -->
            <?php if (!empty($conteudo_pagina[$idioma === 'pt' ? 'subtitulo_pt' : 'subtitulo_en'])): ?>
            <h2 class="poem-title">
                <?php echo $idioma === 'pt' ? htmlspecialchars($conteudo_pagina['subtitulo_pt']) : htmlspecialchars($conteudo_pagina['subtitulo_en']); ?>
            </h2>
            <?php endif; ?>
            
            <!-- Conteúdo do Poema/Capítulo -->
            <?php if (!empty($conteudo_pagina['textos'])): ?>
            <div class="poem-content">
                <?php foreach ($conteudo_pagina['textos'] as $texto): ?>
                    <?php 
                    $conteudo_texto = $idioma === 'pt' ? $texto['conteudo_pt'] : $texto['conteudo_en'];
                    if (empty($conteudo_texto)) continue;
                    echo renderHTML($conteudo_texto);
                    ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Navegação -->
        <div class="navigation">
            <a href="?p=<?php echo $pagina_anterior ?? 1; ?>" 
               class="nav-btn <?php echo !$pagina_anterior ? 'disabled' : ''; ?>">
                <i class="fas fa-chevron-left"></i>
                <?php echo $t['anterior']; ?>
            </a>
            
            <div class="page-indicator">
                <?php echo $pagina_atual . ' / ' . $total_paginas; ?>
            </div>
            
            <a href="?p=<?php echo $pagina_proxima ?? $total_paginas; ?>" 
               class="nav-btn <?php echo !$pagina_proxima ? 'disabled' : ''; ?>">
                <?php echo $t['proxima']; ?>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="empty-message">
        <i class="fas fa-book-open empty-icon"></i>
        <h2><?php echo $t['sem_conteudo']; ?></h2>
        <p style="margin-top: 10px;">
            <?php echo ($idioma === 'pt') ? 'O conteúdo deste livro ainda não está disponível.' : 'This book content is not yet available.'; ?>
        </p>
        <a href="minha_biblioteca.php" class="btn" style="margin-top: 20px; display: inline-block;">
            <i class="fas fa-arrow-left mr-2"></i>
            <?php echo $t['voltar']; ?>
        </a>
    </div>
    <?php endif; ?>
    
    <script>
        // Função de navegação
        function navigateToPage(page) {
            // Navegar sem expor ID na URL (usa sessão)
            const idioma = '<?php echo $idioma; ?>';
            window.location.href = '?p=' + page;
        }
    
        // Navegação por teclado
        document.addEventListener('keydown', function(e) {
            // Seta esquerda: página anterior
            if (e.key === 'ArrowLeft' && <?php echo $pagina_anterior ? 'true' : 'false'; ?>) {
                navigateToPage(<?php echo $pagina_anterior ?? 1; ?>);
            }
            // Seta direita: próxima página
            if (e.key === 'ArrowRight' && <?php echo $pagina_proxima ? 'true' : 'false'; ?>) {
                navigateToPage(<?php echo $pagina_proxima ?? $total_paginas; ?>);
            }
        });
        
        // Suporte para clique no conteúdo para navegação
        var content = document.querySelector('.poem-container');
        if (content) {
            content.addEventListener('click', function(e) {
                var rect = content.getBoundingClientRect();
                var clickX = e.clientX - rect.left;
                var width = rect.width;
                
                // Direita: próxima página
                <?php if ($pagina_proxima): ?>
                if (clickX > width * 0.6) {
                    navigateToPage(<?php echo $pagina_proxima; ?>);
                    return;
                }
                <?php endif; ?>
                
                // Esquerda: página anterior
                <?php if ($pagina_anterior): ?>
                if (clickX < width * 0.4) {
                    navigateToPage(<?php echo $pagina_anterior; ?>);
                    return;
                }
                <?php endif; ?>
            });
        }
        
        // Atualizar links dos botões de navegação
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-btn:not(.disabled)');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    const page = href.split('p=')[1];
                    if (page) {
                        navigateToPage(page);
                    }
                });
            });
        });
        
    </script>
</body>
</html>
