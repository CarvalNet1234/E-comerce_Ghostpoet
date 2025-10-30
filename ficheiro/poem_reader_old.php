<?php
session_start();

// Carregar configuração do banco de dados
require_once '../config/database.php';

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Debug temporário - remover em produção
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "POST data:\n";
    print_r($_POST);
    echo "\nSESSION data:\n";
    print_r($_SESSION);
    echo "\nToken no POST: " . ($_POST['csrf_token'] ?? 'NÃO DEFINIDO') . "\n";
    echo "Token na SESSÃO: " . ($_SESSION['csrf_token'] ?? 'NÃO DEFINIDO') . "\n";
    echo "</pre>";
    exit;
}

// Verificar CSRF token
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token'])) {
    die("Token de segurança não encontrado. Recarregue a página e tente novamente.");
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Token de segurança inválido. Recarregue a página e tente novamente.");
}

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
    $pdo->exec("SET NAMES 'utf8'");
} catch (Exception $e) {
    error_log("Erro ao acessar o banco de dados: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
}

// Obter dados do POST
$livro_id = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);
$idioma = filter_input(INPUT_POST, 'idioma', FILTER_SANITIZE_STRING) ?: 'pt';
$pagina = filter_input(INPUT_POST, 'pagina', FILTER_VALIDATE_INT) ?: 1;

if (!$livro_id) {
    die("ID de livro inválido.");
}

// Validar idioma
if (!in_array($idioma, ['pt', 'en'])) {
    $idioma = 'pt';
}

// Obter detalhes do livro
$livro_stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$livro_stmt->execute([$livro_id]);
$livro = $livro_stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}

// Obter subtítulos relacionados ao livro
$subtitulos_stmt = $pdo->prepare("SELECT * FROM subtitulos WHERE livro_id = ? ORDER BY id ASC");
$subtitulos_stmt->execute([$livro_id]);
$subtitulos = $subtitulos_stmt->fetchAll(PDO::FETCH_ASSOC);

// Função para exibir conteúdo com formatação poética
function formatarConteudoPoetico($conteudo, $idioma) {
    $conteudo = htmlspecialchars_decode($conteudo, ENT_QUOTES);
    
    // Se o conteúdo contém tags HTML, tratar como HTML
    if (strip_tags($conteudo) !== $conteudo) {
        return $conteudo; // Retorna HTML puro
    }
    
    // Caso contrário, dividir em versos (linhas)
    $verso = explode("\n", trim($conteudo));
    $versoFormatados = [];
    
    foreach ($verso as $linha) {
        $linha = trim($linha);
        if (!empty($linha)) {
            $versoFormatados[] = $linha;
        }
    }
    
    return $versoFormatados;
}

// Paginação
$itens_por_pagina = 1;
$total_subtitulos = count($subtitulos);
$total_paginas = max(1, ceil($total_subtitulos / $itens_por_pagina));
$pagina = min($pagina, $total_paginas);
$inicio = ($pagina - 1) * $itens_por_pagina;
$subtitulos_pagina = array_slice($subtitulos, $inicio, $itens_por_pagina);

// Manter o mesmo CSRF token ou gerar novo se não existir
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($livro['titulo_' . $idioma] ?? 'Poesia'); ?> - Ghost Poet</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fontes poéticas -->
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'crimson': ['Crimson Text', 'serif'],
                        'playfair': ['Playfair Display', 'serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'poetry-gold': '#d4af37',
                        'poetry-dark': '#2c3e50',
                        'poetry-cream': '#f8f6f0',
                        'poetry-brown': '#8b4513',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom poetry styles with Tailwind integration */
        .poetry-gradient {
            background: linear-gradient(135deg, #f8f6f0 0%, #e8d5b7 100%);
        }
        
        .verse-quote::before {
            content: '"';
            position: absolute;
            left: -20px;
            color: #d4af37;
            font-size: 2em;
            font-family: 'Playfair Display', serif;
        }
        
        .verse-quote::after {
            content: '"';
            position: absolute;
            right: -20px;
            color: #d4af37;
            font-size: 2em;
            font-family: 'Playfair Display', serif;
        }
        
        @media (max-width: 768px) {
            .verse-quote::before,
            .verse-quote::after {
                display: none;
            }
        }

        .book-header {
            text-align: center;
            margin-bottom: 50px;
            padding-bottom: 30px;
            border-bottom: 2px solid var(--secondary-color);
        }

        .book-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .book-subtitle {
            font-size: 1.1rem;
            color: var(--accent-color);
            font-style: italic;
            margin-bottom: 20px;
        }

        .book-meta {
            font-size: 0.9rem;
            color: #666;
            font-weight: 600;
        }

        .chapter-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--accent-color);
            text-align: center;
            margin: 40px 0 30px 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        .chapter-title::after {
            content: '❦';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--border-color);
            font-size: 1.2rem;
        }

        .poetry-content {
            font-size: 1.2rem;
            line-height: 2.2;
            text-align: center;
            margin: 40px 0;
            padding: 30px;
            background: linear-gradient(145deg, #fafafa, #f0f0f0);
            border-left: 4px solid var(--border-color);
            border-radius: 8px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }

        .verse {
            margin: 15px 0;
            font-style: italic;
            position: relative;
        }

        .verse:first-letter {
            font-size: 1.5em;
            font-weight: 700;
            color: var(--accent-color);
            float: left;
            margin: 0 8px 0 0;
            line-height: 1;
        }

        .verse::before {
            content: '"';
            position: absolute;
            left: -20px;
            color: var(--border-color);
            font-size: 2em;
            font-family: 'Playfair Display', serif;
        }

        .verse::after {
            content: '"';
            position: absolute;
            right: -20px;
            color: var(--border-color);
            font-size: 2em;
            font-family: 'Playfair Display', serif;
        }

        .html-content {
            text-align: left;
            line-height: 1.8;
            font-size: 1.1rem;
            color: var(--text-color);
        }

        .html-content p {
            margin: 15px 0;
            padding: 0;
        }

        .html-content b, .html-content strong {
            color: var(--accent-color);
            font-weight: 700;
        }

        .html-content a {
            color: var(--accent-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .html-content a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        .navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid var(--secondary-color);
        }

        .nav-button {
            background: linear-gradient(145deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-family: 'Crimson Text', serif;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            text-decoration: none;
            display: inline-block;
        }

        .nav-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .nav-button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .page-info {
            font-size: 1rem;
            color: var(--accent-color);
            font-weight: 600;
            text-align: center;
        }

        .language-selector {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .lang-button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 15px;
            margin: 0 5px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Crimson Text', serif;
            font-size: 0.9rem;
        }

        .lang-button:hover {
            background: var(--accent-color);
        }

        .lang-button.active {
            background: var(--border-color);
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Crimson Text', serif;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
        }

        .back-button:hover {
            background: var(--accent-color);
            transform: translateY(-2px);
        }

        .poetry-decoration {
            text-align: center;
            margin: 30px 0;
            color: var(--border-color);
            font-size: 1.5rem;
            font-family: 'Playfair Display', serif;
        }

        /* Responsividade para tablets */
        @media (max-width: 1024px) {
            .poetry-container {
                max-width: 90%;
                margin: 20px auto;
                padding: 30px 20px;
            }
            
            .book-title {
                font-size: 2.2rem;
            }
            
            .poetry-content {
                font-size: 1.1rem;
                padding: 25px 20px;
            }
            
            .verse::before,
            .verse::after {
                display: none; /* Remove aspas em tablets */
            }
        }

        /* Responsividade para smartphones */
        @media (max-width: 768px) {
            .poetry-container {
                margin: 10px;
                padding: 20px 15px;
                max-width: 95%;
                border-radius: 10px;
            }
            
            .book-title {
                font-size: 1.8rem;
                line-height: 1.2;
                margin-bottom: 15px;
            }
            
            .book-subtitle {
                font-size: 1rem;
                margin-bottom: 15px;
            }
            
            .book-meta {
                font-size: 0.8rem;
            }
            
            .chapter-title {
                font-size: 1.4rem;
                margin: 30px 0 20px 0;
            }
            
            .poetry-content {
                font-size: 1rem;
                padding: 20px 15px;
                margin: 30px 0;
                line-height: 1.6;
            }
            
            .verse {
                font-size: 1rem;
                margin: 12px 0;
                line-height: 1.8;
            }
            
            .verse::before,
            .verse::after {
                display: none; /* Remove aspas em mobile */
            }
            
            .verse:first-letter {
                font-size: 1.3em;
                margin-right: 5px;
            }
            
            .html-content {
                font-size: 1rem;
                line-height: 1.6;
            }
            
            .html-content p {
                margin: 12px 0;
            }
            
            .navigation {
                flex-direction: column;
                gap: 20px;
                margin-top: 40px;
                padding-top: 20px;
            }
            
            .nav-button {
                padding: 12px 25px;
                font-size: 1rem;
                width: 100%;
                max-width: 200px;
                margin: 0 auto;
            }
            
            .page-info {
                font-size: 0.9rem;
                order: -1;
                margin-bottom: 10px;
            }
            
            .language-selector, .back-button {
                position: fixed;
                top: 10px;
                z-index: 1000;
                padding: 8px 12px;
                font-size: 0.8rem;
            }
            
            .back-button {
                left: 10px;
            }
            
            .language-selector {
                right: 10px;
            }
            
            .lang-button {
                padding: 6px 10px;
                font-size: 0.8rem;
                margin: 0 3px;
            }
            
            .poetry-decoration {
                font-size: 1.2rem;
                margin: 20px 0;
            }
        }

        /* Responsividade para smartphones pequenos */
        @media (max-width: 480px) {
            .poetry-container {
                margin: 5px;
                padding: 15px 10px;
                max-width: 98%;
            }
            
            .book-title {
                font-size: 1.5rem;
                letter-spacing: 1px;
            }
            
            .chapter-title {
                font-size: 1.2rem;
                letter-spacing: 0.5px;
            }
            
            .poetry-content {
                font-size: 0.95rem;
                padding: 15px 10px;
                margin: 20px 0;
            }
            
            .verse {
                font-size: 0.95rem;
                margin: 10px 0;
            }
            
            .html-content {
                font-size: 0.95rem;
            }
            
            .nav-button {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
            
            .language-selector, .back-button {
                padding: 6px 10px;
                font-size: 0.75rem;
            }
            
            .lang-button {
                padding: 4px 8px;
                font-size: 0.75rem;
            }
        }

        /* Orientação landscape em mobile */
        @media (max-width: 768px) and (orientation: landscape) {
            .poetry-container {
                margin: 5px;
                padding: 15px 20px;
            }
            
            .book-title {
                font-size: 1.6rem;
                margin-bottom: 10px;
            }
            
            .poetry-content {
                padding: 15px 20px;
                margin: 20px 0;
            }
            
            .navigation {
                margin-top: 30px;
                padding-top: 15px;
            }
        }

        /* Estilos específicos para dispositivos móveis */
        .mobile-device .poetry-container {
            margin: 5px;
            padding: 15px 10px;
            max-width: 98%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .mobile-device .book-title {
            font-size: 1.6rem;
            line-height: 1.3;
        }

        .mobile-device .poetry-content {
            padding: 15px 10px;
            margin: 20px 0;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .mobile-device .verse {
            font-size: 0.95rem;
            margin: 10px 0;
            line-height: 1.7;
        }

        .mobile-device .html-content {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .mobile-device .navigation {
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
            padding-top: 15px;
        }

        .mobile-device .nav-button {
            padding: 12px 20px;
            font-size: 0.95rem;
            width: 100%;
            max-width: 180px;
            margin: 0 auto;
        }

        .mobile-device .page-info {
            font-size: 0.85rem;
            order: -1;
            margin-bottom: 8px;
        }

        /* Melhorar legibilidade em telas pequenas */
        @media (max-width: 360px) {
            .poetry-container {
                margin: 2px;
                padding: 12px 8px;
                max-width: 99%;
            }
            
            .book-title {
                font-size: 1.4rem;
                letter-spacing: 0.5px;
            }
            
            .chapter-title {
                font-size: 1.1rem;
                margin: 25px 0 15px 0;
            }
            
            .poetry-content {
                font-size: 0.9rem;
                padding: 12px 8px;
                margin: 15px 0;
            }
            
            .verse {
                font-size: 0.9rem;
                margin: 8px 0;
                line-height: 1.6;
            }
            
            .html-content {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Botão voltar -->
    <a href="../index.php" class="back-button">
        <i class="fas fa-arrow-left"></i> <?php echo ($idioma === 'pt') ? 'Voltar' : 'Back'; ?>
    </a>

    <!-- Seletor de idioma -->
    <div class="language-selector">
        <form method="post" style="display: inline;">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="livro_id" value="<?php echo $livro_id; ?>">
            <input type="hidden" name="pagina" value="<?php echo $pagina; ?>">
            <input type="hidden" name="idioma" value="pt">
            <button type="submit" class="lang-button <?php echo $idioma === 'pt' ? 'active' : ''; ?>">PT</button>
        </form>
        <form method="post" style="display: inline;">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="livro_id" value="<?php echo $livro_id; ?>">
            <input type="hidden" name="pagina" value="<?php echo $pagina; ?>">
            <input type="hidden" name="idioma" value="en">
            <button type="submit" class="lang-button <?php echo $idioma === 'en' ? 'active' : ''; ?>">EN</button>
        </form>
    </div>

    <div class="poetry-container">
        <!-- Cabeçalho do livro -->
        <div class="book-header">
            <h1 class="book-title"><?php echo htmlspecialchars($livro['titulo_' . $idioma] ?? 'Título não disponível'); ?></h1>
            <div class="book-subtitle"><?php echo ($idioma === 'pt') ? 'Poesia' : 'Poetry'; ?></div>
            <div class="book-meta">
                ISBN: <?php echo htmlspecialchars($livro['isbn'] ?? 'ISBN não disponível'); ?>
            </div>
        </div>

        <!-- Conteúdo poético -->
        <?php if (!empty($subtitulos_pagina)): ?>
            <?php foreach ($subtitulos_pagina as $subtitulo): ?>
                <h2 class="chapter-title"><?php echo htmlspecialchars($subtitulo['subtitulo']); ?></h2>
                
                <div class="poetry-decoration">❦ ❦ ❦</div>
                
                <?php
                // Obter textos relacionados ao subtítulo
                $textos_stmt = $pdo->prepare("SELECT * FROM textos WHERE subtitulo_id = ?");
                $textos_stmt->execute([$subtitulo['id']]);
                $textos = $textos_stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($textos as $texto):
                    $conteudo = $texto['conteudo_' . $idioma] ?? '';
                    $conteudoFormatado = formatarConteudoPoetico($conteudo, $idioma);
                    
                    // Verificar se é HTML ou versos
                    $ehHTML = is_string($conteudoFormatado);
                ?>
                    <div class="poetry-content">
                        <?php if ($ehHTML): ?>
                            <!-- Conteúdo HTML -->
                            <div class="html-content"><?php echo $conteudoFormatado; ?></div>
                        <?php else: ?>
                            <!-- Conteúdo poético -->
                            <?php foreach ($conteudoFormatado as $linha): ?>
                                <div class="verse"><?php echo htmlspecialchars($linha); ?></div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
                <div class="poetry-decoration">❦ ❦ ❦</div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="poetry-content">
                <div class="verse"><?php echo ($idioma === 'pt') ? 'Nenhum conteúdo disponível para esta página.' : 'No content available for this page.'; ?></div>
            </div>
        <?php endif; ?>

        <!-- Navegação -->
        <div class="navigation">
            <form method="post" style="display: inline;">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="livro_id" value="<?php echo $livro_id; ?>">
                <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                <input type="hidden" name="pagina" value="<?php echo $pagina - 1; ?>">
                <button type="submit" class="nav-button" <?php echo $pagina <= 1 ? 'disabled' : ''; ?>>
                    <i class="fas fa-chevron-left"></i> <?php echo ($idioma === 'pt') ? 'Anterior' : 'Previous'; ?>
                </button>
            </form>
            
            <div class="page-info">
                <?php echo ($idioma === 'pt') ? 'Página' : 'Page'; ?> <?php echo $pagina; ?> <?php echo ($idioma === 'pt') ? 'de' : 'of'; ?> <?php echo $total_paginas; ?>
            </div>
            
            <form method="post" style="display: inline;">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="livro_id" value="<?php echo $livro_id; ?>">
                <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                <input type="hidden" name="pagina" value="<?php echo $pagina + 1; ?>">
                <button type="submit" class="nav-button" <?php echo $pagina >= $total_paginas ? 'disabled' : ''; ?>>
                    <?php echo ($idioma === 'pt') ? 'Próximo' : 'Next'; ?> <i class="fas fa-chevron-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        // Detectar se é dispositivo móvel
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.poetry-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                container.style.transition = 'all 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
            
            // Efeito de hover nos versos (apenas em desktop)
            if (!isMobile) {
                const verses = document.querySelectorAll('.verse');
                verses.forEach(verse => {
                    verse.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateX(10px)';
                        this.style.transition = 'transform 0.3s ease';
                    });
                    
                    verse.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateX(0)';
                    });
                });
            }
            
            // Melhorar experiência em mobile
            if (isMobile) {
                // Adicionar padding ao body para evitar sobreposição com botões fixos
                document.body.style.paddingTop = '60px';
                document.body.style.paddingBottom = '20px';
                
                // Prevenir zoom duplo toque
                let lastTouchEnd = 0;
                document.addEventListener('touchend', function (event) {
                    const now = (new Date()).getTime();
                    if (now - lastTouchEnd <= 300) {
                        event.preventDefault();
                    }
                    lastTouchEnd = now;
                }, false);
                
                // Melhorar scroll suave
                document.documentElement.style.scrollBehavior = 'smooth';
            }
            
            // Adicionar classe mobile ao body para CSS específico
            if (isMobile) {
                document.body.classList.add('mobile-device');
            }
        });
        
        // Prevenir zoom em inputs
        document.addEventListener('touchstart', function(event) {
            if (event.touches.length > 1) {
                event.preventDefault();
            }
        });
        
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(event) {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    </script>
</body>
</html>
