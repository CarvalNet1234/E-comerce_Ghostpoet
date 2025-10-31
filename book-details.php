<?php
session_start();

// Configuração de idioma
$idioma = $_SESSION['idioma'] ?? 'pt';

// Carregar configuração do banco de dados
require_once 'config/database.php';
require_once 'user_functions.php';

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
} catch (Exception $e) {
    error_log("Erro na conexão: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
}

// Obter ID do livro do GET
$livro_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Se não houver ID, buscar o primeiro livro disponível
if (!$livro_id) {
    $stmt = $pdo->prepare("SELECT id FROM livros ORDER BY id LIMIT 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $livro_id = $result ? $result['id'] : null;
}

// Buscar dados do livro
if ($livro_id) {
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->execute([$livro_id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $livro = false;
}

if (!$livro) {
    // Se não encontrar livro específico, buscar o primeiro disponível
    $stmt = $pdo->prepare("SELECT * FROM livros ORDER BY id LIMIT 1");
    $stmt->execute();
    $livro = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$livro) {
        die("Nenhum livro encontrado na base de dados. <a href='create_sample_books.php'>Criar livros de exemplo</a>");
    }
}

// Buscar todos os livros da base de dados
$stmt = $pdo->prepare("SELECT * FROM livros ORDER BY id DESC");
$stmt->execute();
$todos_livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verificar se o usuário pagou pelo livro atual (se logado)
$usuario_pagou = false;
if (isset($_SESSION['usuario_id'])) {
    $usuario_pagou = usuarioPagouLivro($_SESSION['usuario_id'], $livro_id);
}

// Obter lista de capas disponíveis
$capas_disponiveis = [
    '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', '6.jpg', '7.jpg', '8.jpg', '9.jpg', '10.jpg',
    '11.jpg', '12.jpg', '13.jpg', '14.jpg', '15.jpg', '16.jpg', '2013.jpg', '2014.jpg', '2015.jpg', '2016.jpg',
    'A Três Vozes (1).jpg', 'Alliance_en-2010.jpg', 'Alma_en-2007.jpg', 'Alma_en-2008.jpg',
    'alma_grande_1.jpg', 'alma_grande_2.jpg', 'assinatura.jpg', 'Carta_en_2012.jpg', 'Ciclo-en_2008.jpg',
    'LIBERDDE.jpg', 'LINHA 10.jpg', 'LINHA 11.jpg', 'LINHA 12.jpg', 'LINHA 15.jpg',
    'Linha_en-2013.jpg', 'Linha_en-2014.jpg', 'Linha_en-2015.jpg', 'Linha_en-2016.jpg',
    'Prisioneiro_en-2007.jpg', 'Prisioneiro_en-2008.jpg', 'Reflections_en-2011.jpg', 'Relections-en_2001.jpg',
    'Salmos_en-2008.jpg', 'Tres_en-2008.jpg', 'Prisioneiro_1..jpg', 'Retrato.png'
];

// Função para obter capa aleatória
function getRandomCapa($capas_disponiveis) {
    return $capas_disponiveis[array_rand($capas_disponiveis)];
}

// Função para obter capa baseada no idioma
function getCapaByLanguage($livro, $idioma, $capas_disponiveis) {
    if ($idioma === 'en' && !empty($livro['capa_en'])) {
        return htmlspecialchars($livro['capa_en']);
    } elseif (!empty($livro['capa_pt'])) {
        return htmlspecialchars($livro['capa_pt']);
    } else {
        return 'capas/' . getRandomCapa($capas_disponiveis);
    }
}

// Textos traduzidos
$textos = [
    'pt' => [
        'home' => 'Início',
        'book_details' => 'Detalhes do Livro',
        'synopsis' => 'Sinopse',
        'download_options' => 'Opções de Download',
        'related_books' => 'Outros Livros',
        'download_pdf' => 'Download PDF',
        'download_epub' => 'Download ePub',
        'free' => 'Grátis',
        'back_to_home' => 'Voltar ao Início',
        'ghost_poet' => 'Ghost Poet'
    ],
    'en' => [
        'home' => 'Home',
        'book_details' => 'Book Details',
        'synopsis' => 'Synopsis',
        'download_options' => 'Download Options',
        'related_books' => 'Other Books',
        'download_pdf' => 'Download PDF',
        'download_epub' => 'Download ePub',
        'free' => 'Free',
        'back_to_home' => 'Back to Home',
        'ghost_poet' => 'Ghost Poet'
    ]
];
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $textos[$idioma]['book_details']; ?> - Ghost Poet</title>
    <meta name="description" content="<?php echo ($idioma === 'pt') ? 'Detalhes do livro, sinopse e opções de download' : 'Book details, synopsis and download options'; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="logotipo/logotipo.ico">
    <link rel="shortcut icon" type="image/x-icon" href="logotipo/logotipo.ico">
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/compiled.css">
    
    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tailwind CSS já configurado via arquivo compilado -->
    
    <style>
        /* Prevenir scroll horizontal */
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        
        * {
            box-sizing: border-box;
        }
        
        /* 100% Dark theme */
        body {
            background: #000000;
            min-height: 100vh;
            color: #ffffff;
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #ff6b35, #ff8c42, #e55a2b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Elegant dark ghost effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 107, 53, 0.08) 0%, transparent 60%),
                radial-gradient(circle at 80% 20%, rgba(255, 140, 66, 0.06) 0%, transparent 60%),
                radial-gradient(circle at 50% 50%, rgba(229, 90, 43, 0.04) 0%, transparent 70%),
                radial-gradient(circle at 25% 25%, rgba(45, 45, 45, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(26, 26, 26, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Floating orange particles */
        .orange-particles::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 107, 53, 0.1) 1px, transparent 1px),
                radial-gradient(circle at 80% 70%, rgba(255, 140, 66, 0.08) 1px, transparent 1px),
                radial-gradient(circle at 40% 80%, rgba(229, 90, 43, 0.06) 1px, transparent 1px),
                radial-gradient(circle at 90% 20%, rgba(45, 45, 45, 0.05) 1px, transparent 1px);
            background-size: 300px 300px, 400px 400px, 350px 350px, 250px 250px;
            animation: orangeFloat 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        
        @keyframes orangeFloat {
            0%, 100% {
                transform: translateY(0px) translateX(0px);
                opacity: 0.3;
            }
            25% {
                transform: translateY(-10px) translateX(5px);
                opacity: 0.5;
            }
            50% {
                transform: translateY(-5px) translateX(-5px);
                opacity: 0.4;
            }
            75% {
                transform: translateY(-15px) translateX(3px);
                opacity: 0.6;
            }
        }
        
        .book-cover {
            max-width: 320px;
            width: auto;
            height: auto;
            min-height: 280px;
            object-fit: contain;
            object-position: center;
            border-radius: 15px;
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            background: white;
            padding: 15px;
            box-sizing: border-box;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            image-rendering: pixelated;
            filter: contrast(1.1) saturate(1.1);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            opacity: 0;
            transform: translateY(50px) scale(0.9) rotateX(10deg);
            will-change: transform, opacity, filter;
        }
        
        .book-cover.visible {
            opacity: 1;
            transform: translateY(0) scale(1) rotateX(0deg);
        }
        
        .book-cover:hover {
            transform: scale(1.08) rotateY(8deg) rotateX(2deg);
            box-shadow: 0 30px 60px rgba(251, 146, 60, 0.4);
            filter: contrast(1.2) saturate(1.3) brightness(1.05);
        }
        
        /* Animação contínua ultra suave da capa */
        .book-cover.visible {
            animation: bookFloat 6s ease-in-out infinite;
        }
        
        @keyframes bookFloat {
            0%, 100% {
                transform: translateY(0px) rotateX(0deg);
            }
            25% {
                transform: translateY(-3px) rotateX(1deg);
            }
            50% {
                transform: translateY(-6px) rotateX(0deg);
            }
            75% {
                transform: translateY(-3px) rotateX(-1deg);
            }
        }
        
        .download-btn {
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: translateY(0) scale(1);
            opacity: 0;
            will-change: transform, opacity, box-shadow;
        }
        
        .download-btn.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        
        .download-btn:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 15px 30px rgba(251, 146, 60, 0.4);
            filter: brightness(1.1);
        }
        
        .download-btn:active {
            transform: translateY(-2px) scale(0.98);
            transition: all 0.1s ease;
        }
        
        /* Book Images - Replicado do index.php */
        .book-image {
            width: 100%;
            height: 380px;
            object-fit: contain;
            object-position: center;
            border-radius: 15px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            padding: 10px;
            box-sizing: border-box;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            image-rendering: pixelated;
            filter: contrast(1.1) saturate(1.1);
        }
        
        /* Cor diferente para livro selecionado */
        .book-card.selected-book {
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.1), rgba(255, 140, 66, 0.05)) !important;
            border: 2px solid #ff6b35 !important;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.3) !important;
        }
        
        .book-image:hover {
            transform: scale(1.05) rotateY(5deg);
        }
        
        /* Animação ultra fluida dos cards dos livros - Replicado do index.php */
        .book-card {
            opacity: 0;
            transform: translateY(80px) scale(0.85) rotateX(10deg);
            transition: all 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            filter: blur(2px) brightness(0.8);
            will-change: transform, opacity, filter;
        }
        
        .book-card.visible {
            opacity: 1;
            transform: translateY(0) scale(1) rotateX(0deg);
            filter: blur(0px) brightness(1);
        }
        
        /* Animação suave da imagem do livro */
        .book-card .book-image {
            transition: all 1.0s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: scale(0.8) rotateY(15deg);
            filter: grayscale(0.3) contrast(0.9);
            will-change: transform, filter;
        }
        
        .book-card.visible .book-image {
            transform: scale(1) rotateY(0deg);
            filter: grayscale(0) contrast(1.1);
        }
        
        /* Animação fluida dos elementos de texto */
        .book-card h3,
        .book-card .text-gray-500,
        .book-card .text-gray-800 {
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            opacity: 0;
            transform: translateY(20px) scale(0.95);
            will-change: transform, opacity;
        }
        
        .book-card.visible h3,
        .book-card.visible .text-gray-500,
        .book-card.visible .text-gray-800 {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        
        /* Animação das estrelas ultra fluida */
        .book-card .fa-star {
            transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform: scale(0.6) rotate(180deg);
            opacity: 0;
            filter: blur(1px);
            will-change: transform, opacity, filter;
        }

        .book-card.visible .fa-star {
            transform: scale(1) rotate(0deg);
            opacity: 1;
            filter: blur(0px);
        }
        
        /* Delay escalonado para as estrelas */
        .book-card.visible .fa-star:nth-child(1) { transition-delay: 0.1s; }
        .book-card.visible .fa-star:nth-child(2) { transition-delay: 0.15s; }
        .book-card.visible .fa-star:nth-child(3) { transition-delay: 0.2s; }
        .book-card.visible .fa-star:nth-child(4) { transition-delay: 0.25s; }
        .book-card.visible .fa-star:nth-child(5) { transition-delay: 0.3s; }
        
        /* Efeito de hover ultra elegante */
        .book-card.visible:hover {
            transform: translateY(-8px) scale(1.03) rotateX(2deg) !important;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 20px 40px rgba(251, 146, 60, 0.2);
        }
        
        .book-card.visible:hover .book-image {
            transform: scale(1.08) rotateY(3deg);
            filter: brightness(1.1) contrast(1.2);
        }
        
        /* Animação contínua ultra suave */
        .book-card.visible {
            animation: ultraFloat 8s ease-in-out infinite;
        }
        
        @keyframes ultraFloat {
            0%, 100% {
                transform: translateY(0px) rotateX(0deg);
            }
            25% {
                transform: translateY(-2px) rotateX(0.5deg);
            }
            50% {
                transform: translateY(-4px) rotateX(0deg);
            }
            75% {
                transform: translateY(-2px) rotateX(-0.5deg);
            }
        }
        
        /* Related Books Images */
        .related-book img {
            object-fit: contain;
            object-position: center;
            padding: 8px;
            box-sizing: border-box;
        }
        
        /* Responsive Design for Mobile */
        @media (max-width: 768px) {
            .book-cover {
                width: 100%;
                max-width: none;
                height: 380px;
                min-height: 380px;
                padding: 15px;
            }
            
            .grid-responsive {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }
            
            .text-responsive {
                font-size: 1.5rem !important;
            }
            
            .text-responsive-lg {
                font-size: 1.25rem !important;
            }
            
            .padding-responsive {
                padding: 1rem !important;
            }
            
            /* Animations mais suaves em mobile */
            .related-book {
                transform: translateY(60px) scale(0.9) rotateX(5deg);
                transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            }
            
            .related-book.visible {
                transform: translateY(0) scale(1) rotateX(0deg);
            }
            
            /* Reduzir efeitos de hover em mobile */
            .related-book.visible:hover {
                transform: translateY(-4px) scale(1.02) !important;
            }
            
            /* Ajustar animação contínua para mobile */
            .related-book.visible {
                animation: mobileFloat 6s ease-in-out infinite;
            }
            
            @keyframes mobileFloat {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-2px);
                }
            }
            
            /* Otimizações para performance em mobile */
            .related-book {
                will-change: auto;
            }
            
            .related-book.visible {
                will-change: auto;
            }
            
            /* Reduzir blur em mobile para melhor performance */
            .related-book {
                filter: blur(1px) brightness(0.9);
            }
            
            .related-book.visible {
                filter: blur(0px) brightness(1);
            }
        }
        
        @media (max-width: 480px) {
            .book-cover {
                width: 100%;
                max-width: none;
                height: 380px;
                min-height: 380px;
                padding: 15px;
            }
            
            .text-responsive {
                font-size: 1.25rem !important;
            }
            
            .text-responsive-lg {
                font-size: 1.125rem !important;
            }
            
            /* Animações ainda mais suaves em telas pequenas */
            .related-book {
                transform: translateY(40px) scale(0.95);
                transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            }
            
            .related-book.visible {
                transform: translateY(0) scale(1);
            }
            
            /* Desabilitar animação contínua em telas muito pequenas */
            .related-book.visible {
                animation: none;
            }
        }
        
        /* Estilos para Modais de Pagamento */
        .payment-btn {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: scale(1);
        }
        
        .payment-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }
        
        .payment-btn:active {
            transform: scale(0.98);
        }
        
        /* Animações dos Modais */
        #paypalModal, #mastercardModal {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        #paypalModal div, #mastercardModal div {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        /* Efeitos de loading */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Estilos para inputs do formulário */
        input[type="text"]:focus {
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.1);
        }
        
        /* Efeito de hover nos botões de pagamento */
        .payment-btn:hover {
            filter: brightness(1.1);
        }
        
        /* Estilo para ISBN */
        .text-black {
            background: rgba(255, 255, 255, 0.9);
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        /* Estilo para placeholder do campo de pesquisa */
        #bookSearch::placeholder {
            color: #9ca3af !important; /* Cinza mais claro e visível */
            opacity: 1 !important;
            font-weight: 500;
        }
        
        #bookSearch:focus::placeholder {
            color: #fb923c !important; /* Laranja ao focar */
            opacity: 0.8;
        }
        
        /* Melhorar contraste do campo de pesquisa */
        #bookSearch {
            background-color: #1f2937 !important; /* Fundo mais escuro */
            border-color: #374151 !important; /* Borda mais visível */
            color: #f9fafb !important; /* Texto mais claro */
        }
        
        #bookSearch:focus {
            background-color: #111827 !important;
            border-color: #fb923c !important;
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.1) !important;
        }
        
        /* Animações para elementos de texto */
        .text-animate {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            will-change: transform, opacity;
        }
        
        .text-animate.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        
        /* Animações para seções */
        .section-animate {
            opacity: 0;
            transform: translateX(-50px) scale(0.95);
            transition: all 1.0s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            will-change: transform, opacity;
        }
        
        .section-animate.visible {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
        
        /* Animações para botões de pagamento */
        .payment-btn {
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: scale(1);
            opacity: 0;
            will-change: transform, opacity, box-shadow;
        }
        
        .payment-btn.visible {
            opacity: 1;
            transform: scale(1);
        }
        
        .payment-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            filter: brightness(1.1);
        }
        
        .payment-btn:active {
            transform: scale(0.95);
            transition: all 0.1s ease;
        }
    </style>
</head>

<body class="h-full orange-particles text-text-light" id="main-body">
    <!-- Header Simples -->
    <header class="bg-bg-card/95 backdrop-blur-sm shadow-lg border-b border-accent-orange/20 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 md:py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 md:space-x-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg flex items-center justify-center shadow-lg overflow-hidden">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet Logo" class="w-full h-full object-contain">
                    </div>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-text-light hover:text-accent-orange transition-colors p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo $textos[$idioma]['home']; ?>
                    </a>
                    <a href="index.php#books" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                </nav>
                
                <!-- Carrinho e Login -->
                <div class="hidden md:flex items-center space-x-4">
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <!-- Ícone do Carrinho -->
                        <a href="carrinho.php" class="relative text-text-light hover:text-accent-orange transition-colors duration-300">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span id="cartCount" class="absolute -top-2 -right-2 bg-accent-orange text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                <?php 
                                require_once 'user_functions.php';
                                echo obterContadorCarrinho($_SESSION['usuario_id']);
                                ?>
                            </span>
                        </a>
                        
                        <!-- Menu do Usuário -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-text-light hover:text-accent-orange transition-colors duration-300">
                                <i class="fas fa-user"></i>
                                <span class="hidden lg:block"><?php echo $_SESSION['usuario_nome']; ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            
                            <div class="absolute right-0 top-full pt-2 w-48 bg-bg-card rounded-lg shadow-lg border border-accent-orange/20 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                <div class="py-2">
                                    <a href="perfil.php" class="block px-4 py-2 text-text-light hover:bg-accent-orange hover:text-white transition-colors">
                                        <i class="fas fa-user mr-2"></i>
                                        <?php echo ($idioma === 'pt') ? 'Perfil' : 'Profile'; ?>
                                    </a>
                                    <a href="minha_biblioteca.php" class="block px-4 py-2 text-text-light hover:bg-accent-orange hover:text-white transition-colors">
                                        <i class="fas fa-book-reader mr-2"></i>
                                        <?php echo ($idioma === 'pt') ? 'Minha Biblioteca' : 'My Library'; ?>
                                    </a>
                                    <a href="logout.php" class="block px-4 py-2 text-text-light hover:bg-accent-orange hover:text-white transition-colors">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        <?php echo ($idioma === 'pt') ? 'Sair' : 'Logout'; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Botão de Login -->
                        <a href="login.php" class="bg-accent-orange text-white px-4 py-2 rounded-lg hover:bg-light-orange transition-colors duration-300">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Login' : 'Login'; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 border-t border-accent-orange/20 mt-2">
                <nav class="flex flex-col space-y-3 mt-3">
                    <a href="index.php" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium py-2">
                        <?php echo $textos[$idioma]['home']; ?>
                    </a>
                    <a href="index.php#books" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium py-2">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <a href="carrinho.php" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium py-2 flex items-center justify-between">
                            <span><i class="fas fa-shopping-cart mr-2"></i><?php echo ($idioma === 'pt') ? 'Carrinho' : 'Cart'; ?></span>
                            <span id="mobileCartCount" class="bg-accent-orange text-white text-xs px-2 py-1 rounded-full">
                                <?php echo obterContadorCarrinho($_SESSION['usuario_id']); ?>
                            </span>
                        </a>
                        <a href="perfil.php" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium py-2">
                            <i class="fas fa-user mr-2"></i><?php echo ($idioma === 'pt') ? 'Perfil' : 'Profile'; ?>
                        </a>
                        <a href="minha_biblioteca.php" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium py-2">
                            <i class="fas fa-book-reader mr-2"></i><?php echo ($idioma === 'pt') ? 'Minha Biblioteca' : 'My Library'; ?>
                        </a>
                        <a href="logout.php" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium py-2">
                            <i class="fas fa-sign-out-alt mr-2"></i><?php echo ($idioma === 'pt') ? 'Sair' : 'Logout'; ?>
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="bg-accent-orange text-white px-4 py-2 rounded-lg hover:bg-light-orange transition-colors duration-300 text-center">
                            <i class="fas fa-sign-in-alt mr-2"></i><?php echo ($idioma === 'pt') ? 'Login' : 'Login'; ?>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="container mx-auto px-4 py-8 md:py-12">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm mb-8">
            <a href="index.php" class="text-accent-orange hover:text-light-orange transition-colors duration-300">
                <?php echo $textos[$idioma]['home']; ?>
            </a>
            <i class="fas fa-chevron-right text-text-gray text-xs"></i>
            <span class="text-text-light font-medium">
                <?php echo $textos[$idioma]['book_details']; ?>
            </span>
        </nav>

            <!-- Seção Principal do Livro -->
            <div class="mb-8 md:mb-16">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-[30px] items-start">
                    <!-- Capa do Livro (6/12 = 50%) -->
                    <div class="w-full flex justify-center md:justify-start">
                        <img src="<?php echo getCapaByLanguage($livro, $idioma, $capas_disponiveis); ?>" 
                             alt="<?php echo ($idioma === 'pt') ? 'Capa do Livro' : 'Book Cover'; ?>" 
                             class="book-cover rounded-lg shadow-2xl">
                    </div>
            
                <!-- Informações do Livro (6/12 = 50%) -->
                <div class="w-full min-w-0">
                    <!-- Título do Livro -->
                    <h1 class="text-2xl md:text-3xl font-inter font-bold text-text-light mb-2 md:mb-3 text-responsive text-animate">
                        <?php echo ($idioma === 'pt') ? htmlspecialchars($livro['titulo_pt']) : htmlspecialchars($livro['titulo_en']); ?>
                    </h1>
                    
                    <!-- Informações em linha horizontal -->
                    <div class="flex flex-wrap items-center gap-3 md:gap-4 mb-3 md:mb-4 text-sm">
                        <!-- ISBN -->
                        <div class="flex items-center space-x-1">
                            <span class="text-text-gray font-medium"><?php echo ($idioma === 'pt') ? 'ISBN:' : 'ISBN:'; ?></span>
                            <span class="text-white">978-989-8652-31-07</span>
                        </div>
                        
                        <!-- Autor -->
                        <div class="flex items-center space-x-1">
                            <span class="text-text-gray font-medium"><?php echo ($idioma === 'pt') ? 'Autor:' : 'Author:'; ?></span>
                            <span class="text-accent-orange font-medium text-animate"><?php echo $textos[$idioma]['ghost_poet']; ?></span>
                        </div>
                
                <!-- Rating -->
                        <div class="flex items-center space-x-1">
                    <div class="flex text-accent-orange">
                                <i class="fas fa-star text-xs"></i>
                                <i class="fas fa-star text-xs"></i>
                                <i class="fas fa-star text-xs"></i>
                                <i class="fas fa-star text-xs"></i>
                                <i class="fas fa-star-half-alt text-xs"></i>
                    </div>
                            <span class="text-text-gray text-xs">(4.5)</span>
                        </div>
                </div>
                
                <!-- Sinopse -->
                    <div class="mb-3 md:mb-4 mt-3 md:mt-0">
                        <h3 class="text-base md:text-lg font-inter font-bold text-text-light mb-2 text-responsive-lg">
                        <?php echo $textos[$idioma]['synopsis']; ?>
                    </h3>
                        <div class="text-text-gray leading-relaxed text-sm">
                        <?php 
                        $sinopse = ($idioma === 'pt') ? $livro['sinopse_pt'] : $livro['sinopse_en'];
                        if (empty($sinopse)) {
                            $sinopse = ($idioma === 'pt') 
                                ? 'Esta obra literária apresenta uma coleção cuidadosamente selecionada de textos que exploram as profundezas da experiência humana através da linguagem poética e narrativa.'
                                : 'This literary work presents a carefully selected collection of texts that explore the depths of human experience through poetic and narrative language.';
                        }
                            // Limitar sinopse para layout horizontal
                            $sinopse_short = strlen($sinopse) > 200 ? substr($sinopse, 0, 200) . '...' : $sinopse;
                            echo htmlspecialchars($sinopse_short);
                        ?>
                        </div>
                    </div>
            
                    <!-- Botões de Download normais -->
                    <div class="flex flex-col gap-2 mb-3 md:mb-4">
                        <button onclick="showDownloadMessage('PDF')" class="w-full md:w-64 bg-accent-orange text-white py-3 px-4 rounded-lg font-medium hover:bg-light-orange transition-all duration-300 flex items-center justify-center text-sm">
                            <i class="fas fa-file-pdf mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Download PDF' : 'Download PDF'; ?>
                        </button>
                        <button onclick="showDownloadMessage('ePub')" class="w-full md:w-64 bg-secondary-dark text-text-light py-3 px-4 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 flex items-center justify-center text-sm">
                            <i class="fas fa-book-reader mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Download ePub' : 'Download ePub'; ?>
                        </button>
                    </div>
                    
                    <!-- Informações Adicionais em linha horizontal -->
                    <div class="flex flex-wrap items-center gap-4 text-xs text-text-gray">
                        <div class="flex items-center space-x-1">
                            <span><?php echo ($idioma === 'pt') ? 'Idioma:' : 'Language:'; ?></span>
                            <span class="text-text-light">PT / EN</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span><?php echo ($idioma === 'pt') ? 'Formato:' : 'Format:'; ?></span>
                            <span class="text-text-light">PDF, ePub</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span><?php echo ($idioma === 'pt') ? 'Páginas:' : 'Pages:'; ?></span>
                            <span class="text-text-light">150</span>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Todos os Livros -->
        <?php if (!empty($todos_livros)): ?>
        <section>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                <h2 class="text-3xl font-inter font-bold text-text-light mb-4 md:mb-0 flex items-center all-books-title">
                <i class="fas fa-books mr-3 text-accent-orange"></i>
                <?php echo ($idioma === 'pt') ? 'Todos os Livros' : 'All Books'; ?>
            </h2>
                <div class="flex flex-col sm:flex-row gap-4 items-center">
                    <div class="text-text-gray text-sm">
                        <span class="bg-accent-orange/10 text-accent-orange px-3 py-1 rounded-full">
                            <?php echo count($todos_livros); ?> <?php echo ($idioma === 'pt') ? 'livros disponíveis' : 'books available'; ?>
                        </span>
                    </div>
                    <div class="relative">
                        <input type="text" id="bookSearch" placeholder="<?php echo ($idioma === 'pt') ? 'Buscar livros...' : 'Search books...'; ?>" 
                               class="w-full sm:w-80 md:w-96 px-4 py-2 bg-secondary-dark border border-accent-orange/20 rounded-lg text-text-light placeholder-text-gray focus:border-accent-orange focus:outline-none transition-colors">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-text-gray"></i>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php 
                foreach ($todos_livros as $index => $outro_livro):
                    // Pular livros que o usuário já pagou
                    if (isset($_SESSION['usuario_id']) && usuarioPagouLivro($_SESSION['usuario_id'], $outro_livro['id'])) {
                        continue;
                    }
                ?>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 transition-all duration-500 transform hover:-translate-y-3 h-full flex flex-col shadow-lg hover:shadow-xl book-card <?php echo ($outro_livro['id'] == $livro_id) ? 'selected-book' : ''; ?>" style="transition-delay: <?php echo $index * 0.1; ?>s;">
                    <div class="text-center mb-4 flex-grow">
                        <?php if ($outro_livro['id'] != $livro_id): ?>
                        <form method="POST" action="book-details.php" class="block">
                            <input type="hidden" name="id" value="<?php echo $outro_livro['id']; ?>">
                            <input type="hidden" name="lang" value="<?php echo $idioma; ?>">
                            <button type="submit" class="w-full">
                                <img src="<?php echo getCapaByLanguage($outro_livro, $idioma, $capas_disponiveis); ?>" 
                                     alt="Capa do Livro" 
                                     class="book-image mb-4 w-full cursor-pointer hover:opacity-80 transition-opacity duration-300">
                            </button>
                        </form>
                        <?php else: ?>
                        <img src="<?php echo getCapaByLanguage($outro_livro, $idioma, $capas_disponiveis); ?>" 
                             alt="Capa do Livro" 
                             class="book-image mb-4 w-full">
                        <?php endif; ?>
                        
                        <h3 class="text-sm font-inter font-bold text-gray-800 mb-2">
                            <?php echo ($idioma === 'pt') ? htmlspecialchars($outro_livro['titulo_pt']) : htmlspecialchars($outro_livro['titulo_en']); ?>
                        </h3>
                        
                        <div class="flex items-center justify-center space-x-1 mb-3">
                            <div class="flex text-accent-orange text-sm">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="text-gray-500 text-xs">(4.5)</span>
                        </div>
                        
                        <?php if (!empty($outro_livro['isbn'])): ?>
                        <p class="text-white text-xs mb-3">ISBN: <?php echo htmlspecialchars($outro_livro['isbn']); ?></p>
                        <?php endif; ?>
                        
                        <?php 
                        // Verificar se usuário pagou por este livro
                        $livro_pago = false;
                        if (isset($_SESSION['usuario_id'])) {
                            $livro_pago = usuarioPagouLivro($_SESSION['usuario_id'], $outro_livro['id']);
                        }
                        ?>
                        
                        <?php if (!$livro_pago): ?>
                        <div class="text-center">
                            <span class="text-accent-orange font-bold text-lg">
                                €5
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($outro_livro['id'] == $livro_id): ?>
                        <div class="mt-2 text-center">
                            <span class="bg-accent-orange text-white px-3 py-1 rounded-full text-xs font-medium">
                                <?php echo ($idioma === 'pt') ? 'Atual' : 'Current'; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Ícone de Carrinho ou Badge PAGO -->
                        <div class="mt-4 flex justify-center">
                            <?php if ($livro_pago): ?>
                                <!-- Badge PAGO -->
                                <span class="bg-green-600 text-white px-4 py-2 rounded-full text-xs font-semibold flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    <?php echo ($idioma === 'pt') ? 'PAGO' : 'PAID'; ?>
                                </span>
                            <?php else: ?>
                                <!-- Botão Carrinho -->
                                <button onclick="addToCartDirect(<?php echo $outro_livro['id']; ?>, event)" 
                                        class="w-10 h-10 bg-accent-orange text-primary rounded-full hover:bg-light-orange transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl hover:scale-110"
                                        title="<?php echo ($idioma === 'pt') ? 'Adicionar ao Carrinho' : 'Add to Cart'; ?>"
                                        data-livro-id="<?php echo $outro_livro['id']; ?>">
                                    <i class="fas fa-shopping-cart text-sm"></i>
                                </button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php else: ?>
        <section>
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-secondary-dark rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book text-accent-orange text-2xl"></i>
                </div>
                <h4 class="text-text-light text-lg font-medium mb-2">
                    <?php echo ($idioma === 'pt') ? 'Nenhum livro encontrado' : 'No books found'; ?>
                </h4>
                <p class="text-text-gray">
                    <?php echo ($idioma === 'pt') ? 'Em breve teremos novas obras disponíveis.' : 'We will have new works available soon.'; ?>
                </p>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <!-- Footer Simples -->
    <footer class="bg-bg-card/50 border-t border-accent-orange/20 mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center shadow-lg overflow-hidden">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                    <h3 class="text-xl font-playfair font-bold text-accent-orange mb-2">Ghost Poet</h3>
                    <p class="text-text-gray">
                        <?php echo ($idioma === 'pt') ? 'Sua livraria digital especializada em literatura' : 'Your digital bookstore specialized in literature'; ?>
                    </p>
                    </div>
                </div>
                
                <div class="flex space-x-6">
                    <a href="index.php" class="text-text-gray hover:text-accent-orange transition-colors duration-300">
                        <?php echo $textos[$idioma]['home']; ?>
                    </a>
                    <a href="index.php#books" class="text-text-gray hover:text-accent-orange transition-colors duration-300">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-accent-orange/20 mt-6 pt-6 text-center">
                <p class="text-text-gray text-sm">
                    &copy; 2024 Ghost Poet. <?php echo ($idioma === 'pt') ? 'Todos os direitos reservados.' : 'All rights reserved.'; ?>
                </p>
            </div>
        </div>
    </footer>

    <!-- Modal PayPal -->
    <div id="paypalModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-bg-card rounded-xl shadow-2xl max-w-md w-full p-6 transform transition-all duration-300 scale-95 opacity-0">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-playfair font-bold text-text-light">
                    <?php echo ($idioma === 'pt') ? 'Pagamento via PayPal' : 'PayPal Payment'; ?>
                </h3>
                <button id="closePaypalModal" class="text-text-gray hover:text-text-light transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div class="text-center">
                    <img src="icones/paypal-color-svgrepo-com.svg" alt="PayPal" class="w-16 h-16 mx-auto mb-4">
                    <p class="text-text-gray text-sm">
                        <?php echo ($idioma === 'pt') ? 'Processando pagamento anual via PayPal...' : 'Processing annual payment via PayPal...'; ?>
                    </p>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-secondary-dark rounded-lg">
                        <span class="text-text-light font-medium">
                            <?php echo ($idioma === 'pt') ? 'Valor Anual:' : 'Annual Amount:'; ?>
                        </span>
                        <span class="text-accent-orange font-bold">€5.00</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-secondary-dark rounded-lg">
                        <span class="text-text-light font-medium">
                            <?php echo ($idioma === 'pt') ? 'Taxa PayPal:' : 'PayPal Fee:'; ?>
                        </span>
                        <span class="text-text-gray">€0.60</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-accent-orange/10 rounded-lg border border-accent-orange/20">
                        <span class="text-text-light font-bold">
                            <?php echo ($idioma === 'pt') ? 'Total:' : 'Total:'; ?>
                        </span>
                        <span class="text-accent-orange font-bold text-lg">€5.60</span>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button id="confirmPaypal" class="flex-1 bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-all duration-300">
                        <i class="fab fa-paypal mr-2"></i>
                        <?php echo ($idioma === 'pt') ? 'Pagar com PayPal' : 'Pay with PayPal'; ?>
                    </button>
                    <button id="cancelPaypal" class="px-4 py-3 text-text-gray hover:text-text-light transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Cancelar' : 'Cancel'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Mastercard -->
    <div id="mastercardModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-bg-card rounded-xl shadow-2xl max-w-md w-full p-6 transform transition-all duration-300 scale-95 opacity-0">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-playfair font-bold text-text-light">
                    <?php echo ($idioma === 'pt') ? 'Pagamento via Mastercard' : 'Mastercard Payment'; ?>
                </h3>
                <button id="closeMastercardModal" class="text-text-gray hover:text-text-light transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div class="text-center">
                    <img src="icones/multicaixa-express.png" alt="Mastercard" class="w-16 h-16 mx-auto mb-4">
                    <p class="text-text-gray text-sm">
                        <?php echo ($idioma === 'pt') ? 'Preencha os dados do cartão para pagamento anual' : 'Fill in the card details for annual payment'; ?>
                    </p>
                </div>
                
                <form id="mastercardForm" class="space-y-4">
                    <div>
                        <label class="block text-text-light text-sm font-medium mb-2">
                            <?php echo ($idioma === 'pt') ? 'Número do Cartão:' : 'Card Number:'; ?>
                        </label>
                        <input type="text" placeholder="1234 5678 9012 3456" 
                               class="w-full px-4 py-3 bg-secondary-dark border border-accent-orange/20 rounded-lg text-text-light focus:border-accent-orange focus:outline-none transition-colors">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-text-light text-sm font-medium mb-2">
                                <?php echo ($idioma === 'pt') ? 'Validade:' : 'Expiry:'; ?>
                            </label>
                            <input type="text" placeholder="MM/AA" 
                                   class="w-full px-4 py-3 bg-secondary-dark border border-accent-orange/20 rounded-lg text-text-light focus:border-accent-orange focus:outline-none transition-colors">
                        </div>
                        <div>
                            <label class="block text-text-light text-sm font-medium mb-2">
                                <?php echo ($idioma === 'pt') ? 'CVV:' : 'CVV:'; ?>
                            </label>
                            <input type="text" placeholder="123" 
                                   class="w-full px-4 py-3 bg-secondary-dark border border-accent-orange/20 rounded-lg text-text-light focus:border-accent-orange focus:outline-none transition-colors">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-secondary-dark rounded-lg">
                        <span class="text-text-light font-medium">
                            <?php echo ($idioma === 'pt') ? 'Valor:' : 'Amount:'; ?>
                        </span>
                        <span class="text-accent-orange font-bold text-lg">€5.00</span>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" class="flex-1 bg-red-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-red-700 transition-all duration-300">
                            <i class="fas fa-credit-card mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Pagar com Mastercard' : 'Pay with Mastercard'; ?>
                        </button>
                        <button type="button" id="cancelMastercard" class="px-4 py-3 text-text-gray hover:text-text-light transition-colors">
                            <?php echo ($idioma === 'pt') ? 'Cancelar' : 'Cancel'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript para Animações -->
    <script>
        // Intersection Observer para animações de scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observar todos os elementos com classes de animação
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile menu toggle
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                    const icon = mobileMenuBtn.querySelector('i');
                    if (mobileMenu.classList.contains('hidden')) {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    } else {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    }
                });
                
                // Close menu when clicking on a link
                const mobileMenuLinks = mobileMenu.querySelectorAll('a');
                mobileMenuLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        const icon = mobileMenuBtn.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    });
                });
            }
            
            const animatedElements = document.querySelectorAll('.book-card, .text-animate, .download-btn, .payment-btn, .book-cover');
            animatedElements.forEach(el => {
                observer.observe(el);
            });
            
            // Animação da capa do livro principal
            const bookCover = document.querySelector('.book-cover');
            if (bookCover) {
                const bookCoverObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('visible');
                            }, 200);
                            bookCoverObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.3,
                    rootMargin: '0px 0px -50px 0px'
                });
                
                bookCoverObserver.observe(bookCover);
            }
            
            // Animação dos botões de download
            const downloadBtns = document.querySelectorAll('.download-btn');
            downloadBtns.forEach((btn, index) => {
                const btnObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('visible');
                            }, 300 + (index * 100));
                            btnObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.3,
                    rootMargin: '0px 0px -30px 0px'
                });
                
                btnObserver.observe(btn);
            });
            
            // Animação dos botões de pagamento
            const paymentBtns = document.querySelectorAll('.payment-btn');
            paymentBtns.forEach((btn, index) => {
                const btnObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('visible');
                            }, 500 + (index * 150));
                            btnObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.3,
                    rootMargin: '0px 0px -30px 0px'
                });
                
                btnObserver.observe(btn);
            });
            
            // Animação dos elementos de texto
            const textElements = document.querySelectorAll('.text-animate');
            textElements.forEach((el, index) => {
                const textObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('visible');
                            }, 100 + (index * 100));
                            textObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.3,
                    rootMargin: '0px 0px -30px 0px'
                });
                
                textObserver.observe(el);
            });
            
            // Animação elegante para os cards dos livros relacionados
            const relatedBooksSection = document.querySelector('.grid');
            if (relatedBooksSection) {
                const relatedBookCards = document.querySelectorAll('.book-card');
                
                // Função para animar um card individual com ultra fluidez
                function animateRelatedCard(card, index, isSelected = false) {
                    const delay = index * 80; // Delay mais rápido e elegante
                    
                    setTimeout(() => {
                        card.classList.add('visible');
                        
                        // Se for o livro selecionado, adicionar classe especial
                        if (isSelected) {
                            setTimeout(() => {
                                card.classList.add('selected');
                            }, 200);
                        }
                        
                        // Efeito de "breath" ultra suave após aparecer
                        setTimeout(() => {
                            card.style.transform = 'translateY(0) scale(1.02) rotateX(1deg)';
                            setTimeout(() => {
                                card.style.transform = 'translateY(0) scale(1) rotateX(0deg)';
                            }, 200);
                        }, 300);
                        
                        // Adicionar efeito de pulsação sutil
                        setTimeout(() => {
                            card.style.animation = 'ultraFloat 8s ease-in-out infinite';
                        }, 500);
                        
                    }, delay);
                }
                
                // Observer principal para a seção de livros relacionados
                const relatedBooksObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Animar todos os cards
                            relatedBookCards.forEach((card, index) => {
                                // Verificar se é um livro selecionado
                                const isSelected = card.classList.contains('selected') || 
                                                 card.querySelector('input[name="id"]')?.value === getSelectedBookId();
                                
                                animateRelatedCard(card, index, isSelected);
                            });
                            
                            relatedBooksObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px 0px -30px 0px'
                });
                
                // Observer individual para cada card
                relatedBookCards.forEach((card, index) => {
                    const cardObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && !entry.target.classList.contains('visible')) {
                                const isSelected = card.classList.contains('selected') || 
                                                 card.querySelector('input[name="id"]')?.value === getSelectedBookId();
                                animateRelatedCard(entry.target, index % 6, isSelected);
                                cardObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.3,
                        rootMargin: '0px 0px -50px 0px'
                    });
                    
                    cardObserver.observe(card);
                });
                
                // Função para detectar livro selecionado
                function getSelectedBookId() {
                    const urlParams = new URLSearchParams(window.location.search);
                    return urlParams.get('id') || null;
                }
                
                relatedBooksObserver.observe(relatedBooksSection);
            }
            
            // Controle dos Modais de Pagamento
            const paypalBtn = document.getElementById('paypalBtn');
            const mastercardBtn = document.getElementById('mastercardBtn');
            
            // Verificar se os elementos existem antes de adicionar event listeners
            const paypalModal = document.getElementById('paypalModal');
            const mastercardModal = document.getElementById('mastercardModal');
            const closePaypalModal = document.getElementById('closePaypalModal');
            const closeMastercardModal = document.getElementById('closeMastercardModal');
            const cancelPaypal = document.getElementById('cancelPaypal');
            const cancelMastercard = document.getElementById('cancelMastercard');
            const confirmPaypal = document.getElementById('confirmPaypal');
            const mastercardForm = document.getElementById('mastercardForm');
            
            // Função para abrir modal
            function openModal(modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => {
                    const modalContent = modal.querySelector('div');
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
            
            // Função para fechar modal
            function closeModal(modal) {
                const modalContent = modal.querySelector('div');
                modalContent.classList.remove('scale-100', 'opacity-100');
                modalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 300);
            }
            
            // Event listeners para PayPal
            if (paypalBtn && paypalModal) {
                paypalBtn.addEventListener('click', () => openModal(paypalModal));
            }
            if (closePaypalModal && paypalModal) {
                closePaypalModal.addEventListener('click', () => closeModal(paypalModal));
            }
            if (cancelPaypal && paypalModal) {
                cancelPaypal.addEventListener('click', () => closeModal(paypalModal));
            }
            
            // Event listeners para Mastercard
            if (mastercardBtn && mastercardModal) {
                mastercardBtn.addEventListener('click', () => openModal(mastercardModal));
            }
            if (closeMastercardModal && mastercardModal) {
                closeMastercardModal.addEventListener('click', () => closeModal(mastercardModal));
            }
            if (cancelMastercard && mastercardModal) {
                cancelMastercard.addEventListener('click', () => closeModal(mastercardModal));
            }
            
            // Processar pagamento PayPal
            if (confirmPaypal) {
                confirmPaypal.addEventListener('click', () => {
                // Simular redirecionamento para PayPal
                const loadingText = confirmPaypal.innerHTML;
                confirmPaypal.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processando...';
                confirmPaypal.disabled = true;
                
                setTimeout(() => {
                    showNotificationModal('info', '<?php echo ($idioma === "pt") ? "Redirecionando para o PayPal para pagamento anual..." : "Redirecting to PayPal for annual payment..."; ?>');
                    closeModal(paypalModal);
                    confirmPaypal.innerHTML = loadingText;
                    confirmPaypal.disabled = false;
                }, 2000);
                });
            }
            
            // Processar pagamento Mastercard
            if (mastercardForm) {
                mastercardForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const submitBtn = mastercardForm.querySelector('button[type="submit"]');
                const loadingText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processando...';
                submitBtn.disabled = true;
                
                setTimeout(() => {
                    showNotificationModal('success', '<?php echo ($idioma === "pt") ? "Pagamento anual processado com sucesso! Acesso liberado por 1 ano." : "Annual payment processed successfully! Access granted for 1 year."; ?>');
                    closeModal(mastercardModal);
                    mastercardForm.reset();
                    submitBtn.innerHTML = loadingText;
                    submitBtn.disabled = false;
                }, 2000);
                });
            }
            
            // Fechar modais clicando fora
            if (paypalModal) {
                paypalModal.addEventListener('click', (e) => {
                    if (e.target === paypalModal) {
                        closeModal(paypalModal);
                    }
                });
            }
            
            if (mastercardModal) {
                mastercardModal.addEventListener('click', (e) => {
                    if (e.target === mastercardModal) {
                        closeModal(mastercardModal);
                    }
                });
            }
            
            // Fechar modais com ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (!paypalModal.classList.contains('hidden')) {
                        closeModal(paypalModal);
                    }
                    if (!mastercardModal.classList.contains('hidden')) {
                        closeModal(mastercardModal);
                    }
                }
            });
            
            // Funcionalidade de busca de livros
            const bookSearch = document.getElementById('bookSearch');
            const bookCards = document.querySelectorAll('.book-card');
            
            if (bookSearch && bookCards.length > 0) {
                bookSearch.addEventListener('input', (e) => {
                    const searchTerm = e.target.value.toLowerCase();
                    
                    bookCards.forEach((card, index) => {
                        const title = card.querySelector('h3').textContent.toLowerCase();
                        const isbn = card.querySelector('p') ? card.querySelector('p').textContent.toLowerCase() : '';
                        
                        if (title.includes(searchTerm) || isbn.includes(searchTerm)) {
                            card.style.display = 'flex';
                            card.style.animationDelay = `${index * 0.05}s`;
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Atualizar contador de resultados
                    const visibleCards = Array.from(bookCards).filter(card => card.style.display !== 'none');
                    const counter = document.querySelector('.bg-accent-orange\\/10');
                    if (counter) {
                        counter.textContent = `${visibleCards.length} <?php echo ($idioma === 'pt') ? 'livros encontrados' : 'books found'; ?>`;
                    }
                });
            }
        });
        
        
        // Função para adicionar livro ao carrinho diretamente
        function addToCartDirect(livroId, eventElement = null) {
            console.log('addToCartDirect chamada com livroId:', livroId);
            
            // Se o ID for inválido, tentar obter do atributo data
            const validIds = [<?php echo implode(',', array_column($todos_livros, 'id')); ?>];
            if (!validIds.includes(livroId)) {
                console.warn('ID inválido recebido:', livroId, 'Tentando obter do atributo data...');
                
                // Tentar obter ID do atributo data-livro-id
                let button = null;
                if (eventElement && eventElement.target) {
                    button = eventElement.target.closest('button');
                } else if (window.event && window.event.target) {
                    button = window.event.target.closest('button');
                }
                
                if (button && button.dataset.livroId) {
                    livroId = parseInt(button.dataset.livroId);
                    console.log('ID obtido do atributo data:', livroId);
                }
                
                // Validar novamente
                if (!validIds.includes(livroId)) {
                    alert('<?php echo ($idioma === 'pt') ? 'Erro: ID de livro inválido!' : 'Error: Invalid book ID!'; ?>');
                    console.error('ID inválido:', livroId, 'IDs válidos:', validIds);
                    return;
                }
            }
            
            // Obter título do livro
            const livroData = <?php echo json_encode($todos_livros); ?>;
            const livro = livroData.find(l => l.id == livroId);
            
            if (!livro) {
                console.log('Livro não encontrado na lista');
                alert('<?php echo ($idioma === 'pt') ? 'Livro não encontrado!' : 'Book not found!'; ?>');
                return;
            }
            
            console.log('Livro encontrado:', livro);
            
            // Adicionar diretamente ao carrinho
            const quantidade = 1;
            const preco = 5.00;
            const url = `add_to_cart.php?livro_id=${livroId}&quantidade=${quantidade}&preco=${preco}`;
            
            fetch(url, {
                method: 'GET'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('<?php echo ($idioma === 'pt') ? 'Livro adicionado ao carrinho!' : 'Book added to cart!'; ?>');
                    
                    // Atualizar contador do carrinho se existir
                    const cartCount = document.getElementById('cartCount');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                } else {
                    // Verificar se precisa de login
                    if (data.requires_login) {
                        const confirmLogin = confirm('<?php echo ($idioma === 'pt') ? 'É necessário fazer login para adicionar itens ao carrinho. Deseja fazer login agora?' : 'You need to login to add items to cart. Do you want to login now?'; ?>');
                        if (confirmLogin) {
                            window.location.href = 'login.php?return=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>';
                        }
                    } else {
                        alert('<?php echo ($idioma === 'pt') ? 'Erro: ' : 'Error: '; ?>' + data.message);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('<?php echo ($idioma === 'pt') ? 'Erro de conexão!' : 'Connection error!'; ?>');
            });
        }
        
        // Função para confirmar adição ao carrinho
        function confirmAddToCart() {
            console.log('confirmAddToCart chamada');
            console.log('currentBookId:', currentBookId);
            
            if (!currentBookId) {
                console.log('Erro: currentBookId não definido');
                return;
            }
            
            const quantidade = 1;
            const preco = 5.00;
            
            // Usar GET para facilitar teste via URL
            const url = `add_to_cart.php?livro_id=${currentBookId}&quantidade=${quantidade}&preco=${preco}`;
            
            fetch(url, {
                method: 'GET'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Atualizar contador do carrinho
                    const cartCount = document.getElementById('cartCount');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                    
                    // Mostrar mensagem de sucesso
                    showSuccessMessage('<?php echo ($idioma === 'pt') ? 'Livro adicionado ao carrinho!' : 'Book added to cart!'; ?>');
                    
                    // Animação do ícone
                    const button = document.querySelector(`[data-livro-id="${currentBookId}"]`);
                    if (button) {
                        button.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            button.style.transform = 'scale(1.1)';
                        }, 100);
                        setTimeout(() => {
                            button.style.transform = 'scale(1)';
                        }, 200);
                    }
                } else {
                    // Melhorar feedback de erro
                    if (data.message.includes('não logado') || data.message.includes('not logged')) {
                        showNotificationModal('warning', '<?php echo ($idioma === 'pt') ? 'Você precisa fazer login primeiro!' : 'You need to login first!'; ?>');
                        setTimeout(() => {
                            window.location.href = 'login.php';
                        }, 2000);
                    } else {
                        showNotificationModal('error', '<?php echo ($idioma === 'pt') ? 'Erro: ' : 'Error: '; ?>' + data.message);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotificationModal('error', '<?php echo ($idioma === 'pt') ? 'Erro de conexão: ' : 'Connection error: '; ?>' + error.message);
            })
            .finally(() => {
                // Fechar modal
                document.getElementById('confirmModal').classList.add('hidden');
                currentBookId = null;
                currentBookTitle = '';
            });
        }
        
        // Função para cancelar adição ao carrinho
        function cancelAddToCart() {
            console.log('cancelAddToCart chamada');
            document.getElementById('confirmModal').classList.add('hidden');
            currentBookId = null;
            currentBookTitle = '';
        }
        
        // Função para mostrar mensagem de sucesso
        function showSuccessMessage(message) {
            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50';
            successDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span>${message}</span>
                </div>
            `;
            document.body.appendChild(successDiv);
            
            setTimeout(() => {
                successDiv.remove();
            }, 3000);
        }
    </script>


    <!-- Modal de Notificação -->
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9998] flex items-center justify-center" 
         style="position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; z-index: 9998 !important;">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 border border-gray-300 shadow-xl relative" 
             style="position: relative !important; z-index: 9999 !important;">
            <div class="text-center">
                <div id="notificationIcon" class="text-4xl mb-4">
                    <!-- Ícone será inserido aqui -->
                </div>
                <p id="notificationMessage" class="text-lg text-black mb-6 font-medium">
                    <!-- Mensagem será inserida aqui -->
                </p>
                <div class="flex items-center justify-center gap-3">
                    <button id="notificationPrimary" class="hidden bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors font-semibold"></button>
                    <button id="notificationClose" onclick="closeNotificationModal()" 
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        <?php echo ($idioma === 'pt') ? 'OK' : 'OK'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* CSS adicional para compatibilidade com Safari */
        #confirmModal, #notificationModal {
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            will-change: transform;
        }
        
        #confirmModal .bg-white, #notificationModal .bg-white {
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
        }
        
        /* Forçar z-index no Safari */
        @supports (-webkit-appearance: none) {
            #confirmModal {
                z-index: 9999 !important;
            }
            #notificationModal {
                z-index: 9998 !important;
            }
        }
        
        /* Corrigir flickering no Safari */
        * {
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
        }
        
        /* Estabilizar imagens e capas */
        img, .book-cover, .book-image {
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }
        
        /* Estabilizar elementos com animações */
        .book-card, .text-animate, .download-btn, .payment-btn {
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            will-change: auto;
        }
        
        /* Corrigir problemas específicos do Safari com Tailwind */
        @media screen and (-webkit-min-device-pixel-ratio: 0) {
            .bg-bg-card, .bg-white, .bg-gray-100 {
                -webkit-transform: translateZ(0);
                transform: translateZ(0);
            }
            
            .rounded-lg, .rounded-md, .rounded-xl {
                -webkit-transform: translateZ(0);
                transform: translateZ(0);
            }
            
            .shadow-lg, .shadow-xl, .shadow-2xl {
                -webkit-transform: translateZ(0);
                transform: translateZ(0);
            }
        }
        
        /* Desabilitar animações problemáticas no Safari */
        @supports (-webkit-appearance: none) {
            .animate-pulse, .animate-bounce, .animate-spin {
                animation: none !important;
            }
            
            .transition-all, .transition-colors, .transition-transform {
                transition: none !important;
            }
        }
        
        /* Modal sem scroll e perfeitamente centralizado */
        #confirmModal {
            overflow: hidden !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        
        #confirmModal .bg-white {
            max-height: 90vh !important;
            overflow: hidden !important;
            position: relative !important;
        }
        
                /* Mobile: centralizar capa do livro */
                @media (max-width: 768px) {
                    .book-cover {
                        margin: 0 auto !important;
                        display: block !important;
                    }
                    
                    /* Centralizar "All Books" no mobile */
                    .all-books-title {
                        text-align: center !important;
                        justify-content: center !important;
                    }
                }
        
        /* Garantir que os botões do modal sejam clicáveis */
        #confirmModal button {
            pointer-events: auto !important;
            cursor: pointer !important;
            z-index: 10001 !important;
            position: relative !important;
        }
        
        #confirmModal .bg-white {
            pointer-events: auto !important;
        }
        
        /* Fix dropdown menu - preencher gap invisível */
        .relative.group::before {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 0.5rem;
            background: transparent;
            z-index: 49;
        }
    </style>

    <script>
        // Contexto do livro atual para ações do modal
        if (typeof window.currentBookId === 'undefined') {
            window.currentBookId = null;
        }
        
        // Função para mostrar mensagem de download ou processar download
        function showDownloadMessage(format) {
            <?php if ($usuario_pagou): ?>
            // Usuário pagou - ativar download
            const fileUrl = '<?php echo ($idioma === 'pt') ? 'livros/' : 'books/'; ?>' + format.toLowerCase() + '/' + <?php echo $livro_id; ?> + '.' + format.toLowerCase();
            window.open(fileUrl, '_blank');
            <?php else: ?>
            // Usuário não pagou - mostrar mensagem e oferecer adicionar ao carrinho
            window.currentBookId = <?php echo (int)$livro_id; ?>;
            const message = '<?php echo ($idioma === 'pt') 
                ? 'Para ter acesso ao PDF/ePub, adicione este livro ao carrinho e conclua a compra.' 
                : 'To access PDF/ePub, add this book to cart and complete your purchase.'; ?>';
            const primaryBtn = document.getElementById('notificationPrimary');
            if (primaryBtn) {
                primaryBtn.textContent = '<?php echo ($idioma === 'pt') ? 'Adicionar ao Carrinho' : 'Add to Cart'; ?>';
                primaryBtn.classList.remove('hidden');
                primaryBtn.onclick = function() {
                    closeNotificationModal();
                    addToCartDirect(window.currentBookId);
                };
            }
            showNotificationModal('info', message);
            <?php endif; ?>
        }
        
        // Função para mostrar modal de notificação
        function showNotificationModal(type, message) {
            const modal = document.getElementById('notificationModal');
            const icon = document.getElementById('notificationIcon');
            const messageElement = document.getElementById('notificationMessage');
            
            // Definir ícone baseado no tipo
            switch(type) {
                case 'success':
                    icon.innerHTML = '<i class="fas fa-check-circle text-green-600"></i>';
                    break;
                case 'error':
                    icon.innerHTML = '<i class="fas fa-exclamation-circle text-red-600"></i>';
                    break;
                case 'warning':
                    icon.innerHTML = '<i class="fas fa-exclamation-triangle text-yellow-600"></i>';
                    break;
                case 'info':
                    icon.innerHTML = '<i class="fas fa-info-circle text-blue-600"></i>';
                    break;
                default:
                    icon.innerHTML = '<i class="fas fa-info-circle text-blue-600"></i>';
            }
            
            // Reset do botão primário por padrão
            const primaryBtn = document.getElementById('notificationPrimary');
            if (primaryBtn) {
                // Se ninguém configurou antes de abrir, mantém oculto
                if (primaryBtn.classList.contains('hidden') === false && !primaryBtn.textContent) {
                    primaryBtn.classList.add('hidden');
                }
            }
            messageElement.textContent = message;
            modal.classList.remove('hidden');
        }
        
        // Função para fechar modal de notificação
        function closeNotificationModal() {
            const modal = document.getElementById('notificationModal');
            modal.classList.add('hidden');
            // Limpar estado do botão primário após fechar
            const primaryBtn = document.getElementById('notificationPrimary');
            if (primaryBtn) {
                primaryBtn.classList.add('hidden');
                primaryBtn.textContent = '';
                primaryBtn.onclick = null;
            }
        }
    </script>
</body>
</html>
