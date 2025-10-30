<?php
session_start();

// Carregar configuração do banco de dados
require_once '../config/database.php';

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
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
<html lang="<?php echo $idioma; ?>" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        /* Custom poetry styles */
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
    </style>
</head>

<body class="h-full poetry-gradient font-crimson">
    <!-- Navigation Bar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-sm shadow-lg border-b border-poetry-gold/20">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <!-- Back Button -->
                <a href="../index.php" class="btn btn-outline-primary btn-sm hover:bg-poetry-gold hover:border-poetry-gold transition-all duration-300">
                    <i class="fas fa-arrow-left me-2"></i>
                    <?php echo ($idioma === 'pt') ? 'Voltar' : 'Back'; ?>
                </a>
                
                <!-- Book Title -->
                <h1 class="text-lg md:text-xl font-playfair font-bold text-poetry-dark hidden sm:block">
                    <?php echo htmlspecialchars($livro['titulo_' . $idioma] ?? 'Poesia'); ?>
                </h1>
                
                <!-- Language Selector -->
                <div class="flex gap-2">
                    <a href="?lang=pt" class="btn btn-sm <?php echo ($idioma === 'pt') ? 'btn-primary' : 'btn-outline-primary'; ?> transition-all duration-300">
                        PT
                    </a>
                    <a href="?lang=en" class="btn btn-sm <?php echo ($idioma === 'en') ? 'btn-primary' : 'btn-outline-primary'; ?> transition-all duration-300">
                        EN
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 pb-8">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                
                <!-- Book Header -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-poetry-dark mb-4 leading-tight">
                        <?php echo htmlspecialchars($livro['titulo_' . $idioma] ?? 'Poesia'); ?>
                    </h1>
                    
                    <?php if (!empty($livro['subtitulo_' . $idioma])): ?>
                        <p class="text-lg md:text-xl text-poetry-brown italic mb-4">
                            <?php echo htmlspecialchars($livro['subtitulo_' . $idioma]); ?>
                        </p>
                    <?php endif; ?>
                    
                    <div class="flex justify-center items-center gap-4 text-sm text-gray-600">
                        <?php if (!empty($livro['isbn'])): ?>
                            <span class="bg-poetry-gold/10 px-3 py-1 rounded-full">
                                <i class="fas fa-book me-1"></i>
                                ISBN: <?php echo htmlspecialchars($livro['isbn']); ?>
                            </span>
                        <?php endif; ?>
                        
                        <span class="bg-poetry-gold/10 px-3 py-1 rounded-full">
                            <i class="fas fa-user me-1"></i>
                            Ghost Poet
                        </span>
                    </div>
                </div>

                <!-- Poetry Content -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-poetry-gold/20 p-6 md:p-8">
                    
                    <?php if (!empty($subtitulos_pagina)): ?>
                        <?php foreach ($subtitulos_pagina as $subtitulo): ?>
                            <!-- Chapter Title -->
                            <div class="text-center mb-8">
                                <h2 class="text-2xl md:text-3xl font-playfair font-semibold text-poetry-dark mb-4 relative">
                                    <?php echo htmlspecialchars($subtitulo['subtitulo']); ?>
                                </h2>
                                <div class="flex justify-center items-center gap-4 text-poetry-gold text-xl">
                                    <span>❦</span>
                                    <span>❦</span>
                                    <span>❦</span>
                                </div>
                            </div>
                            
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
                                <div class="mb-8">
                                    <?php if ($ehHTML): ?>
                                        <!-- Conteúdo HTML -->
                                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                                            <?php echo $conteudoFormatado; ?>
                                        </div>
                                    <?php else: ?>
                                        <!-- Conteúdo poético -->
                                        <div class="space-y-4 text-center">
                                            <?php foreach ($conteudoFormatado as $linha): ?>
                                                <div class="text-lg md:text-xl font-crimson text-poetry-dark leading-relaxed verse-quote relative px-8 hover:text-poetry-brown transition-colors duration-300">
                                                    <?php echo htmlspecialchars($linha); ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            
                            <!-- Decoration -->
                            <div class="flex justify-center items-center gap-4 text-poetry-gold text-xl my-8">
                                <span>❦</span>
                                <span>❦</span>
                                <span>❦</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="text-6xl text-poetry-gold/50 mb-4">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h3 class="text-xl font-playfair text-poetry-dark mb-2">
                                <?php echo ($idioma === 'pt') ? 'Conteúdo em breve' : 'Content coming soon'; ?>
                            </h3>
                            <p class="text-gray-600">
                                <?php echo ($idioma === 'pt') ? 'Este livro ainda não possui conteúdo disponível.' : 'This book does not have content available yet.'; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Navigation -->
                <div class="mt-8">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-poetry-gold/20 p-6">
                        
                        <!-- Page Info -->
                        <div class="text-center sm:text-left">
                            <span class="text-sm text-gray-600 font-medium bg-poetry-gold/10 px-4 py-2 rounded-full">
                                <?php echo ($idioma === 'pt') ? 'Página' : 'Page'; ?> 
                                <span class="font-bold text-poetry-dark"><?php echo $pagina; ?></span> 
                                <?php echo ($idioma === 'pt') ? 'de' : 'of'; ?> 
                                <span class="font-bold text-poetry-dark"><?php echo $total_paginas; ?></span>
                            </span>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex gap-3">
                            <!-- Previous Page -->
                            <?php if ($pagina > 1): ?>
                                <form method="post" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="livro_id" value="<?php echo $livro_id; ?>">
                                    <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                                    <input type="hidden" name="pagina" value="<?php echo $pagina - 1; ?>">
                                    <button type="submit" class="btn btn-outline-primary hover:bg-poetry-gold hover:border-poetry-gold transition-all duration-300">
                                        <i class="fas fa-chevron-left me-2"></i>
                                        <?php echo ($idioma === 'pt') ? 'Anterior' : 'Previous'; ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary" disabled>
                                    <i class="fas fa-chevron-left me-2"></i>
                                    <?php echo ($idioma === 'pt') ? 'Anterior' : 'Previous'; ?>
                                </button>
                            <?php endif; ?>

                            <!-- Next Page -->
                            <?php if ($pagina < $total_paginas): ?>
                                <form method="post" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="livro_id" value="<?php echo $livro_id; ?>">
                                    <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                                    <input type="hidden" name="pagina" value="<?php echo $pagina + 1; ?>">
                                    <button type="submit" class="btn btn-primary hover:bg-poetry-brown transition-all duration-300">
                                        <?php echo ($idioma === 'pt') ? 'Próxima' : 'Next'; ?>
                                        <i class="fas fa-chevron-right ms-2"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>
                                    <?php echo ($idioma === 'pt') ? 'Próxima' : 'Next'; ?>
                                    <i class="fas fa-chevron-right ms-2"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Detectar se é dispositivo móvel
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        document.addEventListener('DOMContentLoaded', function() {
            // Animação de entrada
            const main = document.querySelector('main');
            main.style.opacity = '0';
            main.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                main.style.transition = 'all 0.6s ease';
                main.style.opacity = '1';
                main.style.transform = 'translateY(0)';
            }, 100);
            
            // Melhorar experiência em mobile
            if (isMobile) {
                // Prevenir zoom duplo toque
                let lastTouchEnd = 0;
                document.addEventListener('touchend', function (event) {
                    const now = (new Date()).getTime();
                    if (now - lastTouchEnd <= 300) {
                        event.preventDefault();
                    }
                    lastTouchEnd = now;
                }, false);
                
                // Adicionar classe mobile ao body
                document.body.classList.add('mobile-device');
            }
        });
        
        // Prevenir zoom em inputs
        document.addEventListener('touchstart', function(event) {
            if (event.touches.length > 1) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
