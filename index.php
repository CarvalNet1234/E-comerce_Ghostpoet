<?php
session_start();

// Incluir funções do usuário
require_once 'user_functions.php';

// Configuração de idioma
$idioma = isset($_GET['lang']) ? $_GET['lang'] : 'pt';
if (!in_array($idioma, ['pt', 'en'])) {
    $idioma = 'pt';
}

// Carregar configuração do banco de dados
require_once 'config/database.php';

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
} catch (Exception $e) {
    error_log("Erro na conexão: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
}

// Buscar todos os livros para a homepage
$stmt = $pdo->prepare("SELECT * FROM livros ORDER BY id DESC");
$stmt->execute();
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar poemas com paginação
$poemas_por_pagina = 6;
$pagina_atual = isset($_GET['poem_page']) ? (int)$_GET['poem_page'] : 1;
$offset = ($pagina_atual - 1) * $poemas_por_pagina;

// Contar total de poemas
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM poemario");
$stmt->execute();
$total_poemas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_paginas = ceil($total_poemas / $poemas_por_pagina);

// Buscar poemas da página atual
$stmt = $pdo->prepare("SELECT * FROM poemario ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $poemas_por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$poemas = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
        'categories' => 'Categorias',
        'authors' => 'Autores',
        'about' => 'Sobre',
        'login' => 'Login',
        'add_to_cart' => 'Adicionar ao Carrinho',
        'buy_now' => 'Comprar Agora',
        'synopsis' => 'Sinopse',
        'publisher' => 'Editora',
        'isbn' => 'ISBN',
        'language' => 'Idioma',
        'publication_date' => 'Data de Publicação',
        'category' => 'Categoria',
        'literature' => 'Literatura',
        'poetry' => 'Poesia',
        'ghost_poet' => 'Ghost Poet',
        'digital_library' => 'Biblioteca Digital',
        'free' => 'Grátis'
	],
	'en' => [
		'home' => 'Home',
        'categories' => 'Categories',
        'authors' => 'Authors',
        'about' => 'About',
        'login' => 'Login',
        'add_to_cart' => 'Add to Cart',
        'buy_now' => 'Buy Now',
        'synopsis' => 'Synopsis',
        'publisher' => 'Publisher',
        'isbn' => 'ISBN',
        'language' => 'Language',
        'publication_date' => 'Publication Date',
        'category' => 'Category',
        'literature' => 'Literature',
        'poetry' => 'Poetry',
        'ghost_poet' => 'Ghost Poet',
        'digital_library' => 'Digital Library',
        'free' => 'Free'
	]
];

?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($idioma === 'pt') ? 'Ghost Poet Bookstore - Livraria Digital' : 'Ghost Poet Bookstore - Digital Bookstore'; ?></title>
    <meta name="description" content="<?php echo ($idioma === 'pt') ? 'Sua livraria digital especializada em literatura contemporânea, poesia e obras únicas' : 'Your digital bookstore specialized in contemporary literature, poetry and unique works'; ?>">
    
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
    </style>

	<style>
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
        
        /* Hover effects */
        .book-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
        
        /* Background with ghost image */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('images/ghost.png') center/cover no-repeat;
            opacity: 0.05;
            z-index: -1;
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
		}
		
		/* Book Images */
        .book-image {
            width: 100%;
            height: 320px;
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
        
        .book-image:hover {
            transform: scale(1.05) rotateY(5deg);
        }
        
        /* Animação ultra fluida e elegante dos cards dos livros */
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
        
        /* Animação ultra suave da imagem do livro */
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
        
        /* Redução da capa do livro selecionado */
        .book-card.selected .book-image {
            transform: scale(0.85);
            filter: brightness(0.9);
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
        
        .category-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #fb923c, #f97316);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 28px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(251, 146, 60, 0.3);
        }
        
        .category-icon:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 30px rgba(251, 146, 60, 0.5);
        }
        
        /* Scroll Animations */
        .fade-in-up {
				opacity: 0;
            transform: translateY(50px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
			}

        .fade-in-up.visible {
				opacity: 1;
				transform: translateY(0);
			}
			
        /* Carrossel de Poemas */
        .poems-carousel {
		position: relative;
		overflow: hidden;
	}

        .poems-slide {
            display: none;
        }
        
        .poems-slide.active {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .carousel-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 2rem;
            gap: 1rem;
        }
        
        .carousel-btn {
            background: rgba(251, 146, 60, 0.2);
            border: 2px solid #fb923c;
            color: #fb923c;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 18px;
        }
        
        .carousel-btn:hover {
            background: #fb923c;
            color: white;
            transform: scale(1.1);
        }
        
        .carousel-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .carousel-dots {
            display: flex;
            gap: 0.5rem;
        }
        
        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .carousel-dot.active {
            background: #fb923c;
            transform: scale(1.2);
        }
        
        .fade-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }
        
        .fade-in-right {
				opacity: 0;
            transform: translateX(50px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
			}

        .fade-in-right.visible {
				opacity: 1;
            transform: translateX(0);
        }
        
        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .scale-in.visible {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Custom Scrollbar */
        .scrollbar-thin {
            scrollbar-width: thin;
        }
        
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #fb923c;
            border-radius: 3px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #f97316;
        }
        
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #fb923c, #f97316, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Glass Effect */
        .glass {
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(10px);
	}
        
        /* Enhanced Hero Effects */
        .hero-title {
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            color: #ffffff !important;
        }
        
        .hero-title span {
            color: #ffffff !important;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }
        
        .hero-subtitle {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Hero Background */
        #home {
            min-height: 100vh;
            background-attachment: fixed;
        }
        
        /* Ensure background covers full area */
        .hero-background {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        /* Responsive Design for Mobile */
        @media (max-width: 768px) {
            /* Animations mais suaves em mobile */
            .book-card {
                transform: translateY(60px) scale(0.9) rotateX(5deg);
                transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            }
            
            .book-card.visible {
                transform: translateY(0) scale(1) rotateX(0deg);
            }
            
            /* Reduzir efeitos de hover em mobile */
            .book-card.visible:hover {
                transform: translateY(-4px) scale(1.02) !important;
            }
            
            /* Ajustar animação contínua para mobile */
            .book-card.visible {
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
            .book-card {
                will-change: auto;
            }
            
            .book-card.visible {
                will-change: auto;
            }
            
            /* Reduzir blur em mobile para melhor performance */
            .book-card {
                filter: blur(1px) brightness(0.9);
            }
            
            .book-card.visible {
                filter: blur(0px) brightness(1);
            }
        }
        
        @media (max-width: 480px) {
            /* Animações ainda mais suaves em telas pequenas */
            .book-card {
                transform: translateY(40px) scale(0.95);
                transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            }
            
            .book-card.visible {
                transform: translateY(0) scale(1);
            }
            
            /* Desabilitar animação contínua em telas muito pequenas */
            .book-card.visible {
                animation: none;
            }
        }
        
        /* Animações para números */
        .number-counter {
            opacity: 0;
            transform: translateY(30px) scale(0.8);
            transition: all 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            will-change: transform, opacity;
        }
        
        .number-counter.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        
        .number-counter.animate {
            animation: numberPulse 2s ease-in-out infinite;
        }
        
        @keyframes numberPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        /* Efeito de contador animado */
        .counter-text {
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .counter-text.animating {
            color: #fb923c;
            text-shadow: 0 0 10px rgba(251, 146, 60, 0.5);
        }
        
        /* Estilos para campo de pesquisa */
        #bookSearch {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        #bookSearch:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(251, 146, 60, 0.15);
        }
        
        #bookSearch::placeholder {
            transition: color 0.3s ease;
        }
        
        #bookSearch:focus::placeholder {
            color: #fb923c;
        }
        
        /* Animação para cards durante busca */
        .book-card {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .book-card[style*="display: none"] {
            opacity: 0;
            transform: scale(0.8);
        }
        
        .book-card[style*="display: flex"] {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Estilos para paginação */
        .pagination-btn {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: translateY(0);
        }
        
        .pagination-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 146, 60, 0.3);
        }
        
        .pagination-btn.active {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            box-shadow: 0 4px 15px rgba(251, 146, 60, 0.4);
        }
        
        .pagination-info {
            background: rgba(31, 41, 55, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 8px 16px;
            border: 1px solid rgba(251, 146, 60, 0.2);
        }
</style>
</head>

<body class="h-full orange-particles" id="main-body">
    <!-- Header -->
    <header class="bg-black shadow-lg border-b border-accent-orange/20 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet Logo" class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-2xl font-inter font-bold text-text-light hidden md:block">Ghost Poet</h1>
                </div>
                
                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo $textos[$idioma]['home']; ?>
                    </a>
                    <a href="#books" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                    <a href="#categories" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo $textos[$idioma]['categories']; ?>
                    </a>
                </nav>
                
                    <!-- Language & Login -->
                    <div class="flex items-center space-x-3">
                        <!-- Language Selector -->
                    <div class="flex items-center space-x-2">
                        <a href="?lang=pt" class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo ($idioma === 'pt') ? 'bg-accent-orange text-white shadow-md' : 'bg-secondary-dark text-text-gray hover:bg-accent-orange hover:text-white'; ?>">
                            PT
                        </a>
                        <a href="?lang=en" class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo ($idioma === 'en') ? 'bg-accent-orange text-white shadow-md' : 'bg-secondary-dark text-text-gray hover:bg-accent-orange hover:text-white'; ?>">
                            EN
                        </a>
                            </div>
                    
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <!-- User Welcome -->
                        <span class="text-text-light">
                            <?php echo ($idioma === 'pt') ? 'Olá' : 'Hello'; ?>, 
                            <strong class="text-accent-orange"><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>
                        </span>
                    <?php else: ?>
                        <!-- Login Button -->
                        <a href="login.php" class="bg-secondary-dark text-text-light px-4 py-2 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300">
                            <?php echo $textos[$idioma]['login']; ?>
                        </a>
                    <?php endif; ?>
            </div>
        </div>
            </div>
    </header>

    <!-- Breadcrumb -->
    <div class="bg-bg-card/50 py-3">
        <div class="container mx-auto px-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="index.php" class="text-accent-orange hover:text-light-orange transition-colors duration-300">
                    <?php echo $textos[$idioma]['home']; ?>
                </a>
                <i class="fas fa-chevron-right text-text-gray text-xs"></i>
                <span class="text-text-light font-medium">
                    <?php echo ($idioma === 'pt') ? 'Livraria Digital' : 'Digital Bookstore'; ?>
                </span>
            </nav>
    </div>
</div>

    <!-- Hero Banner -->
    <section id="home" class="py-24 relative overflow-hidden hero-background" style="background-image: url('images/fundo23.jpeg');">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-black/85"></div>
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full animate-pulse"></div>
            <div class="absolute top-32 right-20 w-16 h-16 bg-white/5 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-white/8 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-32 right-1/3 w-14 h-14 bg-white/6 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
</div>

        <div class="container mx-auto px-4 text-center relative z-10">
            <!-- Main Title with Enhanced Effects -->
            <div class="mb-8 fade-in-up">
                <h1 class="text-6xl md:text-8xl font-playfair font-bold text-white mb-4 relative hero-title hidden md:block">
                    <span class="inline-block transform hover:scale-105 transition-all duration-500 cursor-default floating-element text-white">
                        <?php echo ($idioma === 'pt') ? 'Universo Ghost Poet' : 'Ghost Poet Universe'; ?>
                    </span>
                </h1>
                <!-- Decorative Line -->
                <div class="w-24 h-1 bg-white/60 mx-auto rounded-full mb-6"></div>
            </div>
            
            <!-- Subtitle with Better Typography -->
            <p class="text-xl md:text-2xl text-white/95 max-w-4xl mx-auto mb-12 fade-in-up font-light leading-relaxed hero-subtitle" style="transition-delay: 0.3s;">
                <?php echo ($idioma === 'pt') ? 'Descubra um mundo de emoções e inspirações através da minha colecção de poemas. Navegue e explore as obras que dão voz aos sentimentos mais profundos.' : 'Discover a world of emotions and inspirations through my collection of poems. Navigate and explore the works that give voice to the deepest feelings.'; ?>
            </p>
            
            <!-- Enhanced Call to Action -->
            <div class="max-w-3xl mx-auto mb-16 fade-in-up" style="transition-delay: 0.4s;">
                <div class="text-center">
                    <button class="bg-accent-orange text-white px-12 py-5 rounded-2xl font-semibold text-lg hover:bg-light-orange transition-all duration-300 shadow-2xl hover:shadow-3xl transform hover:scale-105">
                        <i class="fas fa-book-open mr-3"></i>
                        <?php echo ($idioma === 'pt') ? 'Explorar Biblioteca' : 'Explore Library'; ?>
                    </button>
                </div>
            </div>
            
            <!-- Enhanced Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-5xl mx-auto fade-in-up" style="transition-delay: 0.5s;">
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-book text-white text-xl"></i>
    </div>
                    <div class="text-4xl font-bold text-white mb-2 number-counter">
                        <span class="counter-text" data-target="<?php echo count($livros); ?>">0</span>+
                    </div>
                    <div class="text-white/90 font-medium"><?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?></div>
</div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-globe text-white text-xl"></i>
                    </div>
                    <div class="text-4xl font-bold text-white mb-2 number-counter">
                        <span class="counter-text" data-target="2">0</span>
                    </div>
                    <div class="text-white/90 font-medium"><?php echo ($idioma === 'pt') ? 'Idiomas' : 'Languages'; ?></div>
            </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-clock text-white text-xl"></i>
        </div>
                    <div class="text-4xl font-bold text-white mb-2 number-counter">
                        <span class="counter-text" data-target="24">0</span>/7
                    </div>
                    <div class="text-white/90 font-medium"><?php echo ($idioma === 'pt') ? 'Acesso' : 'Access'; ?></div>
    </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-gift text-white text-xl"></i>
</div>
                    <div class="text-4xl font-bold text-white mb-2 number-counter">
                        <span class="counter-text" data-target="100">0</span>%
                    </div>
                    <div class="text-white/90 font-medium"><?php echo ($idioma === 'pt') ? 'Gratuito' : 'Free'; ?></div>
                </div>
            </div>
    </section>

    <!-- Featured Categories -->
    <section id="categories" class="py-16 bg-primary-dark/30">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                    <?php echo ($idioma === 'pt') ? 'Categorias em Destaque' : 'Featured Categories'; ?>
                </h2>
                <p class="text-text-gray max-w-2xl mx-auto">
                    <?php echo ($idioma === 'pt') ? 'Explore nossa seleção cuidadosa de categorias literárias' : 'Explore our carefully selected literary categories'; ?>
                </p>
        </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Category 1 -->
                <div class="glass rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer fade-in-up scale-in">
                    <div class="category-icon">
                        <i class="fas fa-feather-alt"></i>
    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Poesia' : 'Poetry'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '15+ obras' : '15+ works'; ?></p>
</div>

                <!-- Category 2 -->
                <div class="glass rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer fade-in-up scale-in" style="transition-delay: 0.1s;">
                    <div class="category-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Literatura' : 'Literature'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '25+ obras' : '25+ works'; ?></p>
                </div>
                
                <!-- Category 3 -->
                <div class="glass rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer fade-in-up scale-in" style="transition-delay: 0.2s;">
                    <div class="category-icon">
                        <i class="fas fa-pen-fancy"></i>
                    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Ficção' : 'Fiction'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '12+ obras' : '12+ works'; ?></p>
                </div>
                
                <!-- Category 4 -->
                <div class="glass rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer fade-in-up scale-in" style="transition-delay: 0.3s;">
                    <div class="category-icon">
                        <i class="fas fa-heart"></i>
            </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Romance' : 'Romance'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '8+ obras' : '8+ works'; ?></p>
        </div>
    </div>
</div>
    </section>

    <!-- Featured Books Section -->
    <section id="books" class="py-16 bg-white border-t-2 border-orange-500">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-12 gap-6">
                <div>
                    <h2 class="text-3xl md:text-4xl font-playfair font-bold text-black mb-4">
                        <?php echo ($idioma === 'pt') ? 'Livros em Destaque' : 'Featured Books'; ?>
                    </h2>
                    <p class="text-gray-600">
                        <?php echo ($idioma === 'pt') ? 'Nossa seleção especial de obras literárias' : 'Our special selection of literary works'; ?>
                    </p>
                </div>
                
                <!-- Campo de Pesquisa -->
                <div class="flex flex-col sm:flex-row gap-4 items-center">
                    <div class="relative">
                        <input type="text" id="bookSearch" placeholder="<?php echo ($idioma === 'pt') ? 'Buscar livros...' : 'Search books...'; ?>" 
                               class="w-full sm:w-80 px-4 py-3 pl-12 bg-white border border-gray-300 rounded-lg text-gray-800 placeholder-gray-500 focus:border-accent-orange focus:ring-2 focus:ring-accent-orange/20 focus:outline-none transition-all duration-300 shadow-sm">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    
                    <div class="hidden md:flex space-x-3">
                        <button class="bg-accent-orange text-white px-4 py-2 rounded-lg font-medium hover:bg-light-orange transition-all duration-300">
                            <?php echo ($idioma === 'pt') ? 'Todos' : 'All'; ?>
                        </button>
                        <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-medium border border-orange-300 hover:bg-orange-500 hover:text-white transition-all duration-300">
                            <?php echo ($idioma === 'pt') ? 'Poesia' : 'Poetry'; ?>
                        </button>
                        <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-medium border border-orange-300 hover:bg-orange-500 hover:text-white transition-all duration-300">
                            <?php echo ($idioma === 'pt') ? 'Literatura' : 'Literature'; ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>

            <?php if (!empty($livros)): ?>
                <!-- Contador de Resultados -->
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div class="text-gray-600">
                            <span id="resultCount" class="font-medium"><?php echo count($livros); ?></span> 
                            <?php echo ($idioma === 'pt') ? 'livros encontrados' : 'books found'; ?>
                        </div>
                        <div class="text-sm text-gray-500 hidden md:block">
                            <?php echo ($idioma === 'pt') ? 'Mostrando todos os livros' : 'Showing all books'; ?>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="booksGrid">
                <?php foreach ($livros as $index => $livro): ?>
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 transition-all duration-500 transform hover:-translate-y-3 h-full flex flex-col shadow-lg hover:shadow-xl book-card" style="transition-delay: <?php echo $index * 0.1; ?>s;">
                            <div class="text-center mb-4 flex-grow">
                                <form method="POST" action="book-details.php" class="block">
                                    <input type="hidden" name="id" value="<?php echo $livro['id']; ?>">
                                    <input type="hidden" name="lang" value="<?php echo $idioma; ?>">
                                    <button type="submit" class="w-full">
                                        <img src="<?php echo getCapaByLanguage($livro, $idioma, $capas_disponiveis); ?>" alt="Capa do Livro" class="book-image mb-4 w-full cursor-pointer hover:opacity-80 transition-opacity duration-300">
                                    </button>
                                </form>
                                <h3 class="text-sm font-inter font-bold text-gray-800 mb-2">
                                    <?php echo ($idioma === 'pt') ? htmlspecialchars($livro['titulo_pt']) : htmlspecialchars($livro['titulo_en']); ?>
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
                                <?php if (!empty($livro['isbn'])): ?>
                                    <p class="text-gray-500 text-xs mb-3">ISBN: <?php echo htmlspecialchars($livro['isbn']); ?></p>
                                <?php endif; ?>
                                
                                <!-- Preço -->
                                <div class="text-center">
                                    <span class="text-accent-orange font-bold text-lg">
                                        €10
                                    </span>
                                </div>
                            </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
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
            <?php endif; ?>
</div>
    </section>


    <!-- Newsletter Section -->
    <section class="py-16 bg-gradient-to-r from-accent-orange to-light-orange">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-white mb-4">
                    <?php echo ($idioma === 'pt') ? 'Mantenha-se Atualizado' : 'Stay Updated'; ?>
                </h2>
                <p class="text-xl text-white/90 mb-8">
                    <?php echo ($idioma === 'pt') ? 'Receba as últimas novidades, lançamentos e ofertas especiais diretamente no seu email' : 'Get the latest news, releases and special offers delivered directly to your email'; ?>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto mb-6">
                    <input type="email" placeholder="<?php echo ($idioma === 'pt') ? 'Seu endereço de email' : 'Your email address'; ?>" 
                           class="flex-1 px-6 py-4 rounded-xl border-0 focus:ring-2 focus:ring-white/50 focus:outline-none text-lg">
                    <button class="bg-white text-accent-orange px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg">
                        <?php echo ($idioma === 'pt') ? 'Inscrever-se' : 'Subscribe'; ?>
		</button>
		</div>
                <p class="text-white/70 text-sm">
                    <?php echo ($idioma === 'pt') ? 'Prometemos não enviar spam. Cancele a inscrição a qualquer momento.' : 'We promise not to spam. Unsubscribe at any time.'; ?>
                </p>
		</div>
    </div>
    </section>

    <!-- Poemário Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                    <?php echo ($idioma === 'pt') ? 'POEMÁRIO' : 'POETRY COLLECTION'; ?>
                </h2>
                <p class="text-text-gray max-w-2xl mx-auto mb-8">
                    <?php echo ($idioma === 'pt') ? 'Uma seleção de poemas publicados' : 'A selection of published poems'; ?>
                </p>
                
                <!-- Player de Música -->
                <div class="bg-black/80 backdrop-blur-sm rounded-xl p-4 max-w-xs mx-auto border border-accent-orange/20">
                    <div class="flex items-center justify-center space-x-3 mb-3">
                        
                        
                    </div>
                    
                    <audio id="poetryMusic" controls class="w-full h-8">
                        <source src="ficheiro/musicas/1.mp3" type="audio/mpeg">
                        <source src="ficheiro/musicas/2.mp3" type="audio/mpeg">
                        <source src="ficheiro/musicas/3.mp3" type="audio/mpeg">
                    </audio>
                    
                    <div class="flex items-center justify-center space-x-1 mt-2">
                        
                       
                    </div>
                </div>
            </div>

            <?php if (!empty($poemas)): ?>
            <div class="poems-carousel">
                <?php 
                $poemas_por_slide = 6;
                $slides = array_chunk($poemas, $poemas_por_slide);
                $total_slides = count($slides);
                ?>
                
                <?php foreach ($slides as $slide_index => $slide_poemas): ?>
                <div class="poems-slide <?php echo $slide_index === 0 ? 'active' : ''; ?>">
                    <?php foreach ($slide_poemas as $poema): ?>
                    <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 fade-in-up">
                        <div class="text-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-accent-orange to-light-orange rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                                <i class="fas fa-feather-alt text-white text-lg"></i>
                            </div>
                            <h3 class="text-sm font-inter font-bold text-text-light mb-2">
                                <?php echo htmlspecialchars($poema['titulo_' . $idioma]); ?>
                            </h3>
                            <p class="text-accent-orange text-sm mb-4"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                        </div>
                        
                        <div class="text-text-gray leading-relaxed text-sm max-h-64 overflow-y-auto scrollbar-thin scrollbar-thumb-accent-orange scrollbar-track-transparent">
		<?php
                            // Mostrar texto completo do poema
                            $conteudo = strip_tags($poema['texto_' . $idioma]);
                            $conteudo = htmlspecialchars_decode($conteudo);
                            echo nl2br($conteudo);
                            ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                
                <!-- Navegação do Carrossel -->
                <div class="carousel-nav">
                    <button class="carousel-btn" id="prevBtn" onclick="changeSlide(-1)">
                        <i class="fas fa-chevron-left"></i>
		</button>
                    
                    <div class="carousel-dots">
                        <?php for ($i = 0; $i < $total_slides; $i++): ?>
                        <div class="carousel-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $i + 1; ?>)"></div>
                        <?php endfor; ?>
                    </div>
                    
                    <button class="carousel-btn" id="nextBtn" onclick="changeSlide(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-secondary-dark rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-feather-alt text-accent-orange text-2xl"></i>
            </div>
                <h4 class="text-text-light text-lg font-medium mb-2">
                    <?php echo ($idioma === 'pt') ? 'Nenhum poema encontrado' : 'No poems found'; ?>
                </h4>
                <p class="text-text-gray">
                    <?php echo ($idioma === 'pt') ? 'Em breve teremos novos poemas disponíveis.' : 'We will have new poems available soon.'; ?>
                </p>
                </div>
            <?php endif; ?>
            
            <!-- Paginação dos Poemas -->
            <?php if ($total_paginas > 1): ?>
            <div class="flex justify-center items-center space-x-2 mt-8">
                <!-- Botão Anterior -->
                <?php if ($pagina_atual > 1): ?>
                    <a href="?lang=<?php echo $idioma; ?>&poem_page=<?php echo $pagina_atual - 1; ?>" 
                       class="pagination-btn px-4 py-2 bg-secondary-dark text-text-light rounded-lg hover:bg-accent-orange hover:text-white flex items-center space-x-2">
                        <i class="fas fa-chevron-left"></i>
                        <span><?php echo ($idioma === 'pt') ? 'Anterior' : 'Previous'; ?></span>
                    </a>
                <?php endif; ?>
                
                <!-- Números das Páginas -->
                <div class="flex space-x-2">
                    <?php
                    $inicio = max(1, $pagina_atual - 2);
                    $fim = min($total_paginas, $pagina_atual + 2);
                    
                    for ($i = $inicio; $i <= $fim; $i++):
                    ?>
                        <a href="?lang=<?php echo $idioma; ?>&poem_page=<?php echo $i; ?>" 
                           class="pagination-btn px-3 py-2 rounded-lg <?php echo $i == $pagina_atual ? 'active bg-accent-orange text-white' : 'bg-secondary-dark text-text-light hover:bg-accent-orange hover:text-white'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
                
                <!-- Botão Próximo -->
                <?php if ($pagina_atual < $total_paginas): ?>
                    <a href="?lang=<?php echo $idioma; ?>&poem_page=<?php echo $pagina_atual + 1; ?>" 
                       class="pagination-btn px-4 py-2 bg-secondary-dark text-text-light rounded-lg hover:bg-accent-orange hover:text-white flex items-center space-x-2">
                        <span><?php echo ($idioma === 'pt') ? 'Próximo' : 'Next'; ?></span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Informações da Paginação -->
            <div class="text-center mt-4">
                <div class="pagination-info inline-block">
                    <p class="text-text-light text-sm">
                        <?php echo ($idioma === 'pt') ? 'Página' : 'Page'; ?> <?php echo $pagina_atual; ?> 
                        <?php echo ($idioma === 'pt') ? 'de' : 'of'; ?> <?php echo $total_paginas; ?> 
                        (<?php echo $total_poemas; ?> <?php echo ($idioma === 'pt') ? 'poemas' : 'poems'; ?>)
                    </p>
                </div>
            </div>
            <?php endif; ?>
            </div>
    </section>

    <!-- Footer Simples -->
    <footer class="bg-black border-t border-accent-orange/20 mt-8">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-2 md:mb-0 flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-lg overflow-hidden">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h3 class="text-lg font-playfair font-bold text-accent-orange mb-1 hidden md:block">Ghost Poet</h3>
                        <p class="text-text-gray text-sm">
                            <?php echo ($idioma === 'pt') ? 'Livraria digital' : 'Digital bookstore'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="flex space-x-6">
                    <a href="#home" class="text-text-gray hover:text-accent-orange transition-colors duration-300">
                        <?php echo $textos[$idioma]['home']; ?>
                    </a>
                    <a href="#books" class="text-text-gray hover:text-accent-orange transition-colors duration-300">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                    <a href="#categories" class="text-text-gray hover:text-accent-orange transition-colors duration-300">
                        <?php echo ($idioma === 'pt') ? 'Categorias' : 'Categories'; ?>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-accent-orange/20 mt-3 pt-3 text-center">
                <p class="text-text-gray text-xs">
                    &copy; 2024 Ghost Poet. <?php echo ($idioma === 'pt') ? 'Todos os direitos reservados.' : 'All rights reserved.'; ?>
                </p>
        </div>
    </div>
</footer>

    <!-- JavaScript para Animações de Scroll -->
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


        // Sistema de Carrossel de Poemas
        let slideIndex = 1;
        const totalSlides = <?php echo isset($total_slides) ? $total_slides : 1; ?>;
        
        function showSlide(n) {
            const slides = document.querySelectorAll('.poems-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            
            if (n > totalSlides) { slideIndex = 1; }
            if (n < 1) { slideIndex = totalSlides; }
            
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            if (slides[slideIndex - 1]) {
                slides[slideIndex - 1].classList.add('active');
            }
            if (dots[slideIndex - 1]) {
                dots[slideIndex - 1].classList.add('active');
            }
            
            // Atualizar botões
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            if (prevBtn && nextBtn) {
                prevBtn.disabled = slideIndex === 1;
                nextBtn.disabled = slideIndex === totalSlides;
            }
        }
        
        function changeSlide(n) {
            showSlide(slideIndex += n);
        }
        
        function currentSlide(n) {
            showSlide(slideIndex = n);
        }
        
        // Auto-play do carrossel
        function autoSlide() {
            if (totalSlides > 1) {
                changeSlide(1);
            }
        }
        
        // Observar todos os elementos com classes de animação
        document.addEventListener('DOMContentLoaded', () => {
            const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right, .scale-in');
            animatedElements.forEach(el => {
                observer.observe(el);
            });
            
            // Animação elegante para os cards dos livros
            const booksSection = document.getElementById('books');
            if (booksSection) {
                const bookCards = document.querySelectorAll('.book-card');
                
                // Função para animar um card individual com ultra fluidez
                function animateCard(card, index, isSelected = false) {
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
                
                // Observer principal para a seção de livros
                const booksObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Animar todos os cards
                            bookCards.forEach((card, index) => {
                                // Verificar se é um livro selecionado (pode ser detectado por URL ou classe)
                                const isSelected = card.classList.contains('selected') || 
                                                 card.querySelector('input[name="id"]')?.value === getSelectedBookId();
                                
                                animateCard(card, index, isSelected);
                            });
                            
                            booksObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1, // Trigger mais cedo
                    rootMargin: '0px 0px -30px 0px'
                });
                
                // Observer individual para cada card (para animação ao rolar)
                bookCards.forEach((card, index) => {
                    const cardObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && !entry.target.classList.contains('visible')) {
                                const isSelected = card.classList.contains('selected') || 
                                                 card.querySelector('input[name="id"]')?.value === getSelectedBookId();
                                animateCard(entry.target, index % 6, isSelected); // Delay baseado na posição na linha
                                cardObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.3,
                        rootMargin: '0px 0px -50px 0px'
                    });
                    
                    cardObserver.observe(card);
                });
                
                // Função para detectar livro selecionado (baseado na URL ou estado)
                function getSelectedBookId() {
                    // Pode ser implementado para detectar livro selecionado via URL ou localStorage
                    return null; // Por enquanto retorna null
                }
                
                booksObserver.observe(booksSection);
            }
            
            // Inicializar carrossel
            showSlide(slideIndex);
            
            // Auto-play a cada 8 segundos
            if (totalSlides > 1) {
                setInterval(autoSlide, 8000);
            }

            // Adicionar efeito parallax ao background
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallax = document.querySelector('body::before');
                if (parallax) {
                    const speed = scrolled * 0.5;
                    parallax.style.transform = `translateY(${speed}px)`;
                }
            });

            // Adicionar efeito de hover melhorado aos cards
            const cards = document.querySelectorAll('.glass');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0) scale(1)';
                });
            });
            
            // Animação dos números
            const numberCounters = document.querySelectorAll('.number-counter');
            const counterTexts = document.querySelectorAll('.counter-text');
            
            // Observer para os números
            const numberObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        
                        // Animar contador
                        const counterText = entry.target.querySelector('.counter-text');
                        if (counterText) {
                            const target = parseInt(counterText.getAttribute('data-target'));
                            animateCounter(counterText, target);
                        }
                        
                        numberObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.5,
                rootMargin: '0px 0px -50px 0px'
            });
            
            // Observar todos os números
            numberCounters.forEach(counter => {
                numberObserver.observe(counter);
            });
            
            // Função para animar contador
            function animateCounter(element, target) {
                let current = 0;
                const increment = target / 60; // 60 frames para 1 segundo
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                        element.classList.add('animate');
                    }
                    element.textContent = Math.floor(current);
                }, 16); // ~60fps
            }
            
            // Funcionalidade de busca de livros
            const bookSearch = document.getElementById('bookSearch');
            const bookCards = document.querySelectorAll('.book-card');
            const resultCount = document.getElementById('resultCount');
            
            if (bookSearch && bookCards.length > 0) {
                bookSearch.addEventListener('input', (e) => {
                    const searchTerm = e.target.value.toLowerCase();
                    let visibleCount = 0;
                    
                    bookCards.forEach((card, index) => {
                        const title = card.querySelector('h3').textContent.toLowerCase();
                        const isbn = card.querySelector('p') ? card.querySelector('p').textContent.toLowerCase() : '';
                        
                        if (title.includes(searchTerm) || isbn.includes(searchTerm)) {
                            card.style.display = 'flex';
                            card.style.animationDelay = `${index * 0.05}s`;
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Atualizar contador de resultados
                    if (resultCount) {
                        resultCount.textContent = visibleCount;
                    }
                    
                    // Mostrar mensagem quando não há resultados
                    if (visibleCount === 0 && searchTerm.length > 0) {
                        showNoResults(searchTerm);
                    } else {
                        hideNoResults();
                    }
                });
            }
            
            // Função para mostrar mensagem de "nenhum resultado"
            function showNoResults(searchTerm) {
                let noResultsDiv = document.getElementById('noResults');
                if (!noResultsDiv) {
                    noResultsDiv = document.createElement('div');
                    noResultsDiv.id = 'noResults';
                    noResultsDiv.className = 'text-center py-12 col-span-full';
                    noResultsDiv.innerHTML = `
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-search text-gray-400 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-600 mb-2">
                            <?php echo ($idioma === 'pt') ? 'Nenhum livro encontrado' : 'No books found'; ?>
                        </h4>
                        <p class="text-gray-500">
                            <?php echo ($idioma === 'pt') ? 'Tente uma busca diferente' : 'Try a different search'; ?>
                        </p>
                    `;
                    document.getElementById('booksGrid').appendChild(noResultsDiv);
                }
            }
            
            // Função para esconder mensagem de "nenhum resultado"
            function hideNoResults() {
                const noResultsDiv = document.getElementById('noResults');
                if (noResultsDiv) {
                    noResultsDiv.remove();
                }
            }
            
            // Controle de música do poemário
            const poetryMusic = document.getElementById('poetryMusic');
            const playBtn = document.getElementById('playMusic');
            const pauseBtn = document.getElementById('pauseMusic');
            
            if (poetryMusic && playBtn && pauseBtn) {
                // Configurar música para loop
                poetryMusic.loop = true;
                poetryMusic.volume = 0.3; // Volume baixo para ambiente
                
                // Botão play
                playBtn.addEventListener('click', () => {
                    poetryMusic.play();
                    playBtn.style.display = 'none';
                    pauseBtn.style.display = 'inline-flex';
                });
                
                // Botão pause
                pauseBtn.addEventListener('click', () => {
                    poetryMusic.pause();
                    playBtn.style.display = 'inline-flex';
                    pauseBtn.style.display = 'none';
                });
                
                // Inicialmente mostrar apenas o botão play
                pauseBtn.style.display = 'none';
                
                // Controle automático baseado na visibilidade da seção
                const poetrySection = document.querySelector('section');
                const musicObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Seção visível - opcional: tocar automaticamente
                            // poetryMusic.play();
                        } else {
                            // Seção não visível - pausar
                            poetryMusic.pause();
                            playBtn.style.display = 'inline-flex';
                            pauseBtn.style.display = 'none';
                        }
                    });
                }, { threshold: 0.5 });
                
                musicObserver.observe(poetrySection);
            }
        });

        // 100% Dark theme - no toggle needed

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
			});
		</script>
		</body>
</html>
