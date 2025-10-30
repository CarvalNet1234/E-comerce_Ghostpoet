<?php
session_start();

// Carregar configuração do banco de dados
require_once 'config/database.php';

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
} catch (Exception $e) {
    error_log("Erro na conexão: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
}

// Obter todos os livros com ISBN (otimizado)
try {
    $livros_stmt = $pdo->prepare("SELECT id, isbn, capa_pt, capa_en FROM livros ORDER BY id DESC");
    $livros_stmt->execute();
$livros = $livros_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar livros: " . $e->getMessage());
    $livros = [];
}

// Obter todos os poemas (otimizado)
try {
    $poemas_stmt = $pdo->prepare("SELECT titulo_pt, texto_pt, titulo_en, texto_en FROM poemario ORDER BY id DESC");
    $poemas_stmt->execute();
$poemas = $poemas_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar poemas: " . $e->getMessage());
    $poemas = [];
}

// Codificar os poemas para passar para o JavaScript (seguro)
$poemas_json = json_encode($poemas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

// Define o idioma com base na URL, padrão para português (pt) - com validação
$idioma = isset($_GET['lang']) && in_array($_GET['lang'], ['pt', 'en']) ? $_GET['lang'] : 'pt';

// Definir textos conforme o idioma
$textos = [
	'pt' => [
		'home' => 'Home',
		'poemario' => 'Poemário',
		'sobre' => 'Sobre',
		'assinaturas' => 'Assinaturas',
		'newsletter' => 'Newsletter',
		'idioma' => 'Idioma',
		'portugues' => 'Português',
		'ingles' => 'Inglês',
        'explore_books' => 'Explore Nossos Livros',
        'discover_poetry' => 'Descubra a Poesia',
        'read_more' => 'Ler Mais',
        'no_books' => 'Nenhum livro disponível no momento.',
        'no_poems' => 'Nenhum poema disponível no momento.',
	],
	'en' => [
		'home' => 'Home',
		'poemario' => 'Poemary',
		'sobre' => 'About',
		'assinaturas' => 'Signatures',
		'newsletter' => 'Newsletter',
		'idioma' => 'Language',
		'portugues' => 'Portuguese',
		'ingles' => 'English',
        'explore_books' => 'Explore Our Books',
        'discover_poetry' => 'Discover Poetry',
        'read_more' => 'Read More',
        'no_books' => 'No books available at the moment.',
        'no_poems' => 'No poems available at the moment.',
	]
];

// Gerar CSRF token se não existir
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>" class="h-full">
<head>
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghost Poet - <?php echo ($idioma === 'pt') ? 'Poesia e Literatura' : 'Poetry and Literature'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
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
                        'primary-dark': '#1a1a1a',
                        'secondary-dark': '#2d2d2d',
                        'accent-orange': '#ff6b35',
                        'light-orange': '#ff8c42',
                        'dark-orange': '#e55a2b',
                        'text-light': '#f5f5f5',
                        'text-gray': '#b0b0b0',
                        'bg-dark': '#0f0f0f',
                        'bg-card': '#1e1e1e',
                    }
                }
            }
        }
    </script>

	<style>
        /* Dark theme with orange accents */
        .dark-gradient {
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2d2d2d 100%);
            min-height: 100vh;
            color: #f5f5f5;
        }
        
        /* Dark theme with light mode toggle */
        .light-gradient {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 50%, #e9ecef 100%);
            min-height: 100vh;
            color: #1a1a1a;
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
        
        /* Modern overlay effects */
        .modern-overlay {
            position: relative;
        }
        
        .modern-overlay::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(135deg, transparent 40%, rgba(255, 107, 53, 0.02) 50%, transparent 60%),
                radial-gradient(ellipse at top left, rgba(255, 107, 53, 0.02) 0%, transparent 50%),
                radial-gradient(ellipse at bottom right, rgba(255, 140, 66, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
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
        
        /* Advanced hover effects */
        .book-card:hover {
            transform: translateY(-8px) scale(1.02);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .poem-card:hover {
            transform: translateY(-5px) scale(1.01);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #ff6b35, #ff8c42, #e55a2b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Glass effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Pulse animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
        
        /* Ultra Modern carousel styles */
        .owl-carousel .owl-item {
            padding: 0 20px;
        }
        
        .owl-nav button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 107, 53, 0.95) !important;
            color: white !important;
            border: none !important;
            border-radius: 50% !important;
            width: 60px !important;
            height: 60px !important;
            font-size: 20px !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
            backdrop-filter: blur(10px);
        }
        
        .owl-nav button:hover {
            background: rgba(255, 140, 66, 1) !important;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 8px 25px rgba(255, 140, 66, 0.6);
        }
        
        .owl-nav .owl-prev {
            left: -35px;
        }
        
        .owl-nav .owl-next {
            right: -35px;
        }
        
        /* Hide dots completely */
        .owl-dots {
            display: none !important;
        }
        
        /* Poems carousel specific styles */
        .poems-carousel .owl-nav button {
            background: rgba(229, 90, 43, 0.95) !important;
            box-shadow: 0 6px 20px rgba(229, 90, 43, 0.4);
        }
        
        .poems-carousel .owl-nav button:hover {
            background: rgba(255, 107, 53, 1) !important;
            box-shadow: 0 8px 25px rgba(255, 107, 53, 0.6);
        }
        
        /* Responsive carousel */
        @media (max-width: 768px) {
            .owl-nav button {
                width: 40px !important;
                height: 40px !important;
                font-size: 16px !important;
            }
            
            .owl-nav .owl-prev {
                left: -20px;
            }
            
            .owl-nav .owl-next {
                right: -20px;
            }
	}
</style>
</head>

<body class="h-full dark-gradient orange-particles" id="main-body">
    <!-- Navigation -->
    <nav class="bg-bg-card/95 backdrop-blur-sm shadow-lg border-b border-accent-orange/20 sticky top-0 z-50 modern-overlay">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-book text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-inter font-bold text-text-light">Ghost Poet</h1>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Início' : 'Home'; ?>
                    </a>
                    <a href="#authors" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Autores' : 'Authors'; ?>
                    </a>
                    <a href="#books" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                    <a href="#about" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Sobre' : 'About'; ?>
                    </a>
                    <a href="#contact" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo ($idioma === 'pt') ? 'Contato' : 'Contact'; ?>
                    </a>
                </div>
                
                <!-- Theme Toggle & Language Selector -->
                <div class="flex items-center space-x-3">
                    <!-- Theme Toggle (Sun Button) -->
                    <button id="theme-toggle" class="w-10 h-10 bg-accent-orange rounded-lg flex items-center justify-center text-white hover:bg-light-orange transition-all duration-300 shadow-lg">
                        <i class="fas fa-sun text-sm"></i>
                    </button>
                    
                    <!-- Language Selector -->
                    <div class="flex items-center space-x-2">
                        <a href="?lang=pt" class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo ($idioma === 'pt') ? 'bg-accent-orange text-white shadow-md' : 'bg-secondary-dark text-text-gray hover:bg-accent-orange hover:text-white'; ?>">
                            PT
                        </a>
                        <a href="?lang=en" class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-300 <?php echo ($idioma === 'en') ? 'bg-accent-orange text-white shadow-md' : 'bg-secondary-dark text-text-gray hover:bg-accent-orange hover:text-white'; ?>">
                            EN
                        </a>
                    </div>
                </div>
                                </div>
                            </div>
    </nav>

    <!-- Hero Banner -->
    <section class="bg-gradient-to-r from-accent-orange to-light-orange py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl md:text-7xl font-playfair font-bold text-white mb-6">
                <?php echo ($idioma === 'pt') ? 'Ghost Poet Bookstore' : 'Ghost Poet Bookstore'; ?>
            </h1>
            <p class="text-2xl text-white/90 max-w-3xl mx-auto mb-8">
                <?php echo ($idioma === 'pt') ? 'Sua livraria digital especializada em literatura contemporânea, poesia e obras únicas' : 'Your digital bookstore specialized in contemporary literature, poetry and unique works'; ?>
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-12">
                <div class="relative">
                    <input type="text" placeholder="<?php echo ($idioma === 'pt') ? 'Buscar livros, autores, categorias...' : 'Search books, authors, categories...'; ?>" 
                           class="w-full px-6 py-4 pl-14 rounded-xl border-0 focus:ring-2 focus:ring-white/50 focus:outline-none text-lg">
                    <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <button class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-accent-orange text-white px-6 py-2 rounded-lg hover:bg-light-orange transition-all duration-300">
                        <?php echo ($idioma === 'pt') ? 'Buscar' : 'Search'; ?>
                    </button>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2"><?php echo count($livros); ?>+</div>
                    <div class="text-white/80"><?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?></div>
                            </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">2</div>
                    <div class="text-white/80"><?php echo ($idioma === 'pt') ? 'Idiomas' : 'Languages'; ?></div>
                                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">24/7</div>
                    <div class="text-white/80"><?php echo ($idioma === 'pt') ? 'Acesso' : 'Access'; ?></div>
                            </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2">100%</div>
                    <div class="text-white/80"><?php echo ($idioma === 'pt') ? 'Gratuito' : 'Free'; ?></div>
                        </div>
                    </div>
            </div>
    </section>

    <!-- Featured Categories -->
    <section class="py-16 bg-secondary-dark/20">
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
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-feather-alt text-white text-2xl"></i>
    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Poesia' : 'Poetry'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '15+ obras' : '15+ works'; ?></p>
</div>

                <!-- Category 2 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-white text-2xl"></i>
                    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Literatura' : 'Literature'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '25+ obras' : '25+ works'; ?></p>
                </div>
                
                <!-- Category 3 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-pen-fancy text-white text-2xl"></i>
                    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Ficção' : 'Fiction'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '12+ obras' : '12+ works'; ?></p>
                </div>
                
                <!-- Category 4 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-heart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-text-light font-bold mb-2"><?php echo ($idioma === 'pt') ? 'Romance' : 'Romance'; ?></h3>
                    <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? '8+ obras' : '8+ works'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books Section -->
    <section id="books" class="py-16 modern-overlay">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                        <?php echo ($idioma === 'pt') ? 'Livros em Destaque' : 'Featured Books'; ?>
                    </h2>
                    <p class="text-text-gray">
                        <?php echo ($idioma === 'pt') ? 'Nossa seleção especial de obras literárias' : 'Our special selection of literary works'; ?>
                    </p>
                </div>
                <div class="hidden md:flex space-x-3">
                    <button class="bg-accent-orange text-white px-4 py-2 rounded-lg font-medium hover:bg-light-orange transition-all duration-300">
                        <?php echo ($idioma === 'pt') ? 'Todos' : 'All'; ?>
                </button>
                    <button class="bg-secondary-dark text-text-light px-4 py-2 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300">
                        <?php echo ($idioma === 'pt') ? 'Poesia' : 'Poetry'; ?>
                    </button>
                    <button class="bg-secondary-dark text-text-light px-4 py-2 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300">
                        <?php echo ($idioma === 'pt') ? 'Literatura' : 'Literature'; ?>
                </button>
            </div>
        </div>

            <?php if (!empty($livros)): ?>
                <!-- Books Carousel -->
                <div class="owl-carousel owl-theme">
                    <?php foreach ($livros as $livro): ?>
                        <!-- Dark Book Card with Stretch -->
                        <div class="item">
                            <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 book-card hover:shadow-2xl transition-all duration-300 h-full flex flex-col">
                                <!-- Book Cover -->
                                <div class="text-center mb-6 flex-shrink-0">
                                    <form method="post" action="ficheiro/poem_reader.php" class="inline-block">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="livro_id" value="<?php echo htmlspecialchars($livro['id']); ?>">
                                        <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                                        <input type="hidden" name="pagina" value="1">
                                        <button type="submit" class="group relative block">
                                            <?php if($idioma == 'pt'): ?>
                                                <img src="<?php echo htmlspecialchars($livro['capa_pt']); ?>" 
                                                     alt="Capa do Livro" 
                                                     class="w-full max-w-xs mx-auto h-64 object-cover rounded-lg shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                                            <?php else: ?>
                                                <img src="<?php echo htmlspecialchars($livro['capa_en']); ?>" 
                                                     alt="Book Cover" 
                                                     class="w-full max-w-xs mx-auto h-64 object-cover rounded-lg shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                                            <?php endif; ?>
                                            
                                            <!-- Hover Overlay -->
                                            <div class="absolute inset-0 bg-gradient-to-t from-accent-orange/30 via-transparent to-transparent rounded-lg opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center">
                                                <div class="bg-bg-card/90 backdrop-blur-sm rounded-full p-3 shadow-xl">
                                                    <i class="fas fa-book-open text-accent-orange text-lg"></i>
    </div>
                                            </div>
                                        </button>
                                    </form>
</div>

                                <!-- Book Info - Stretch Content -->
                                <div class="text-center flex-grow flex flex-col justify-between">
                                    <?php if (!empty($livro['isbn'])): ?>
                                        <div class="mb-4">
                                            <span class="inline-flex items-center gap-2 bg-accent-orange/10 text-accent-orange px-3 py-1 rounded-full text-xs font-medium">
                                                <i class="fas fa-barcode"></i>
                                                <span class="font-mono"><?php echo htmlspecialchars($livro['isbn']); ?></span>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Action Buttons -->
                                    <div class="mt-auto space-y-2">
                                        <form method="post" action="ficheiro/poem_reader.php" class="inline-block w-full">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <input type="hidden" name="livro_id" value="<?php echo htmlspecialchars($livro['id']); ?>">
                                            <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                                            <input type="hidden" name="pagina" value="1">
                                            <button type="submit" class="bg-accent-orange text-white px-4 py-2 rounded-lg font-medium hover:bg-light-orange transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 w-full">
                                                <i class="fas fa-book-open me-2"></i>
                                                <?php echo ($idioma == 'pt') ? 'Ler' : 'Read'; ?>
                </button>
                                        </form>
                                        <a href="book-details.php?id=<?php echo $livro['id']; ?>&lang=<?php echo $idioma; ?>" class="block">
                                            <button class="bg-secondary-dark text-text-light px-4 py-2 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 w-full">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <?php echo ($idioma == 'pt') ? 'Detalhes' : 'Details'; ?>
                </button>
                                        </a>
            </div>
        </div>
    </div>
</div>
                    <?php endforeach; ?>
            </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <div class="text-6xl text-poetry-gold/50 mb-4">
                        <i class="fas fa-book"></i>
        </div>
                    <h4 class="text-xl font-playfair text-poetry-dark mb-2">
                        <?php echo $textos[$idioma]['no_books']; ?>
                    </h4>
    </div>
            <?php endif; ?>
</div>
    </section>

    <!-- Poems Section -->
    <section id="poems" class="py-16 modern-overlay">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-2 bg-accent-orange/10 text-accent-orange px-3 py-1 rounded-full text-sm font-medium mb-3">
                    <i class="fas fa-feather-alt"></i>
                    <span><?php echo ($idioma === 'pt') ? 'Poemas em Destaque' : 'Featured Poems'; ?></span>
                </div>
                <h3 class="text-2xl md:text-3xl font-inter font-bold gradient-text mb-4">
                    <?php echo ($idioma === 'pt') ? 'Descubra a Poesia' : 'Discover Poetry'; ?>
                </h3>
                <p class="text-lg text-text-gray max-w-xl mx-auto">
                    <?php echo ($idioma === 'pt') ? 'Explore uma seleção de poemas que capturam a essência da literatura.' : 'Explore a selection of poems that capture the essence of literature.'; ?>
                </p>
            </div>

            <?php if (!empty($poemas)): ?>
                <!-- Poems Carousel -->
                <div class="owl-carousel owl-theme poems-carousel">
                    <?php foreach (array_slice($poemas, 0, 8) as $poema): ?>
                        <!-- Dark Poem Card with Stretch -->
                        <div class="item">
                            <div class="bg-bg-card/90 backdrop-blur-sm rounded-xl shadow-xl p-6 poem-card hover:shadow-2xl transition-all duration-300 h-full flex flex-col">
                                <!-- Poem Header -->
                                <div class="mb-4 flex-shrink-0">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-accent-orange to-light-orange rounded-lg flex items-center justify-center">
                                            <i class="fas fa-feather-alt text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs font-semibold text-accent-orange uppercase tracking-wider">
                                                <?php echo ($idioma == 'pt') ? 'Poema' : 'Poem'; ?>
                                            </span>
                                            <h4 class="text-lg font-inter font-bold text-text-light mt-1">
                                                <?php echo htmlspecialchars($poema['titulo_' . $idioma] ?? ''); ?>
                                            </h4>
        </div>
    </div>
</div>

                                <!-- Poem Content - Justified Text -->
                                <div class="mb-4 flex-grow">
                                    <div class="bg-secondary-dark/50 rounded-lg p-4 h-full">
                                        <div class="text-text-light font-crimson leading-relaxed text-justify">
<?php 
                                            $texto = $poema['texto_' . $idioma] ?? '';
                                            $versos = explode("\n", $texto);
                                            $primeiros_versos = array_slice($versos, 0, 3);
                                            foreach ($primeiros_versos as $verso) {
                                                if (trim($verso)) {
                                                    echo '<p class="mb-2 italic text-sm">' . htmlspecialchars(trim($verso)) . '</p>';
                                                }
                                            }
                                            if (count($versos) > 3) {
                                                echo '<div class="mt-3">';
                                                echo '<div class="inline-flex items-center gap-2 bg-accent-orange/10 text-accent-orange px-3 py-1 rounded-full text-xs font-medium">';
                                                echo '<i class="fas fa-ellipsis-h"></i>';
                                                echo '<span>' . (count($versos) - 3) . ' ' . (($idioma == 'pt') ? 'versos mais' : 'more verses') . '</span>';
                                                echo '</div>';
                                                echo '</div>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Poem Footer -->
                                <div class="flex items-center justify-between flex-shrink-0">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 bg-gradient-to-br from-accent-orange to-light-orange rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white text-xs"></i>
                                        </div>
                                        <span class="text-xs font-medium text-text-gray">Ghost Poet</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <button class="w-8 h-8 bg-gradient-to-r from-red-400 to-red-500 rounded-lg flex items-center justify-center text-white hover:from-red-500 hover:to-red-600 transition-all duration-300 transform hover:scale-110">
                                            <i class="fas fa-heart text-xs"></i>
                </button>
                                        <button class="w-8 h-8 bg-gradient-to-r from-accent-orange to-light-orange rounded-lg flex items-center justify-center text-white hover:from-light-orange hover:to-accent-orange transition-all duration-300 transform hover:scale-110">
                                            <i class="fas fa-share-alt text-xs"></i>
                </button>
            </div>
        </div>
    </div>
</div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <div class="text-6xl text-poetry-gold/50 mb-4">
                        <i class="fas fa-feather-alt"></i>
		</div>
                    <h4 class="text-xl font-playfair text-poetry-dark mb-2">
                        <?php echo $textos[$idioma]['no_poems']; ?>
                    </h4>
		</div>
            <?php endif; ?>
		</div>
    </section>

    <!-- Featured Authors Section -->
    <section class="py-16 bg-secondary-dark/20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                    <?php echo ($idioma === 'pt') ? 'Autores em Destaque' : 'Featured Authors'; ?>
                </h2>
                <p class="text-text-gray max-w-2xl mx-auto">
                    <?php echo ($idioma === 'pt') ? 'Conheça os talentosos autores por trás das nossas obras' : 'Meet the talented authors behind our works'; ?>
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Author 1 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-accent-orange to-light-orange rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-white text-2xl font-bold">GP</span>
                    </div>
                    <h3 class="text-xl font-inter font-bold text-text-light mb-2">Ghost Poet</h3>
                    <p class="text-accent-orange text-sm mb-4"><?php echo ($idioma === 'pt') ? 'Autor Principal' : 'Main Author'; ?></p>
                    <p class="text-text-gray text-sm mb-6">
                        <?php echo ($idioma === 'pt') ? 'Escritor contemporâneo especializado em poesia e literatura, com mais de 50 obras publicadas.' : 'Contemporary writer specialized in poetry and literature, with over 50 published works.'; ?>
                    </p>
                    <div class="flex items-center justify-center space-x-4">
                        <div class="text-center">
                            <div class="text-text-light font-bold">50+</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Obras' : 'Works'; ?></div>
                        </div>
                        <div class="text-center">
                            <div class="text-text-light font-bold">4.8★</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Rating' : 'Rating'; ?></div>
                        </div>
                        <div class="text-center">
                            <div class="text-text-light font-bold">10K+</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Leitores' : 'Readers'; ?></div>
                        </div>
                    </div>
                </div>
                
                <!-- Author 2 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-accent-orange to-light-orange rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-white text-2xl font-bold">MS</span>
                    </div>
                    <h3 class="text-xl font-inter font-bold text-text-light mb-2">Maria Silva</h3>
                    <p class="text-accent-orange text-sm mb-4"><?php echo ($idioma === 'pt') ? 'Poeta Contemporânea' : 'Contemporary Poet'; ?></p>
                    <p class="text-text-gray text-sm mb-6">
                        <?php echo ($idioma === 'pt') ? 'Especialista em versos modernos e experimentais, com foco em temas sociais e emocionais.' : 'Specialist in modern and experimental verses, focusing on social and emotional themes.'; ?>
                    </p>
                    <div class="flex items-center justify-center space-x-4">
                        <div class="text-center">
                            <div class="text-text-light font-bold">25+</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Obras' : 'Works'; ?></div>
                        </div>
                        <div class="text-center">
                        <div class="text-text-light font-bold">4.6★</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Rating' : 'Rating'; ?></div>
                        </div>
                        <div class="text-center">
                            <div class="text-text-light font-bold">5K+</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Leitores' : 'Readers'; ?></div>
                        </div>
                    </div>
                </div>
                
                <!-- Author 3 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8 text-center hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-accent-orange to-light-orange rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-white text-2xl font-bold">JS</span>
                    </div>
                    <h3 class="text-xl font-inter font-bold text-text-light mb-2">João Santos</h3>
                    <p class="text-accent-orange text-sm mb-4"><?php echo ($idioma === 'pt') ? 'Escritor de Ficção' : 'Fiction Writer'; ?></p>
                    <p class="text-text-gray text-sm mb-6">
                        <?php echo ($idioma === 'pt') ? 'Autor de romances e contos, conhecido por suas narrativas envolventes e personagens complexos.' : 'Author of novels and short stories, known for his engaging narratives and complex characters.'; ?>
                    </p>
                    <div class="flex items-center justify-center space-x-4">
                        <div class="text-center">
                            <div class="text-text-light font-bold">18+</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Obras' : 'Works'; ?></div>
                        </div>
                        <div class="text-center">
                            <div class="text-text-light font-bold">4.7★</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Rating' : 'Rating'; ?></div>
                        </div>
                        <div class="text-center">
                            <div class="text-text-light font-bold">8K+</div>
                            <div class="text-text-gray text-xs"><?php echo ($idioma === 'pt') ? 'Leitores' : 'Readers'; ?></div>
                        </div>
                    </div>
                </div>
            </div>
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

    <!-- Testimonials Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                    <?php echo ($idioma === 'pt') ? 'O Que Nossos Leitores Dizem' : 'What Our Readers Say'; ?>
                </h2>
                <p class="text-text-gray max-w-2xl mx-auto">
                    <?php echo ($idioma === 'pt') ? 'Depoimentos reais de quem já descobriu nossa livraria' : 'Real testimonials from those who have discovered our bookstore'; ?>
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="flex text-accent-orange mr-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Há 3 dias' : '3 days ago'; ?></span>
                    </div>
                    <p class="text-text-gray mb-6 italic text-lg">
                        <?php echo ($idioma === 'pt') ? '"Uma livraria digital excepcional! A qualidade dos livros e a facilidade de acesso são impressionantes."' : '"An exceptional digital bookstore! The quality of books and ease of access are impressive."'; ?>
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-accent-orange rounded-full flex items-center justify-center text-white font-bold mr-4">
                            AC
                        </div>
                        <div>
                            <h4 class="text-text-light font-semibold">Ana Costa</h4>
                            <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Leitora Assídua' : 'Regular Reader'; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="flex text-accent-orange mr-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Há 1 semana' : '1 week ago'; ?></span>
                    </div>
                    <p class="text-text-gray mb-6 italic text-lg">
                        <?php echo ($idioma === 'pt') ? '"A variedade de categorias e a qualidade das obras me impressionaram. Recomendo para todos os amantes da literatura."' : '"The variety of categories and quality of works impressed me. I recommend it to all literature lovers."'; ?>
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-accent-orange rounded-full flex items-center justify-center text-white font-bold mr-4">
                            PC
                        </div>
                        <div>
                            <h4 class="text-text-light font-semibold">Pedro Carvalho</h4>
                            <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Crítico Literário' : 'Literary Critic'; ?></p>
                        </div>
		</div>
		</div>

                <!-- Testimonial 3 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="flex text-accent-orange mr-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
		</div>
                        <span class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Há 5 dias' : '5 days ago'; ?></span>
		</div>
                    <p class="text-text-gray mb-6 italic text-lg">
                        <?php echo ($idioma === 'pt') ? '"Interface intuitiva e livros de qualidade. Uma experiência de leitura digital perfeita!"' : '"Intuitive interface and quality books. A perfect digital reading experience!"'; ?>
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-accent-orange rounded-full flex items-center justify-center text-white font-bold mr-4">
                            LC
                        </div>
                        <div>
                            <h4 class="text-text-light font-semibold">Luísa Ferreira</h4>
                            <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Estudante de Literatura' : 'Literature Student'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary-dark text-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About Bookstore -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-book text-white text-xl"></i>
                        </div>
                        <h5 class="text-2xl font-playfair font-bold text-accent-orange">Ghost Poet Bookstore</h5>
                    </div>
                    <p class="text-text-gray leading-relaxed mb-6 max-w-md">
                        <?php echo ($idioma === 'pt') ? 'Sua livraria digital especializada em literatura contemporânea, poesia e obras únicas. Oferecemos acesso gratuito a uma coleção cuidadosamente selecionada de livros em português e inglês.' : 'Your digital bookstore specialized in contemporary literature, poetry and unique works. We offer free access to a carefully selected collection of books in Portuguese and English.'; ?>
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-secondary-dark rounded-lg flex items-center justify-center text-accent-orange hover:bg-accent-orange hover:text-white transition-all duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-secondary-dark rounded-lg flex items-center justify-center text-accent-orange hover:bg-accent-orange hover:text-white transition-all duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-secondary-dark rounded-lg flex items-center justify-center text-accent-orange hover:bg-accent-orange hover:text-white transition-all duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-secondary-dark rounded-lg flex items-center justify-center text-accent-orange hover:bg-accent-orange hover:text-white transition-all duration-300">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                </div>
            </div>
                
            <!-- Quick Links -->
                <div>
                    <h5 class="text-xl font-inter font-bold mb-6 text-accent-orange">
                        <?php echo ($idioma === 'pt') ? 'Links Rápidos' : 'Quick Links'; ?>
                    </h5>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo $textos[$idioma]['home']; ?></a></li>
                        <li><a href="#books" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?></a></li>
                        <li><a href="#authors" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo ($idioma === 'pt') ? 'Autores' : 'Authors'; ?></a></li>
                        <li><a href="#categories" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo ($idioma === 'pt') ? 'Categorias' : 'Categories'; ?></a></li>
                        <li><a href="#about" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo $textos[$idioma]['sobre']; ?></a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h5 class="text-xl font-inter font-bold mb-6 text-accent-orange">
                        <?php echo ($idioma === 'pt') ? 'Informações' : 'Information'; ?>
                    </h5>
                    <ul class="space-y-3">
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-accent-orange"></i>
                            <span class="text-text-gray">info@ghostpoet.com</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-globe text-accent-orange"></i>
                            <span class="text-text-gray">www.ghostpoet.com</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-clock text-accent-orange"></i>
                            <span class="text-text-gray"><?php echo ($idioma === 'pt') ? '24/7 Online' : '24/7 Online'; ?></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-language text-accent-orange"></i>
                            <span class="text-text-gray"><?php echo ($idioma === 'pt') ? 'PT / EN' : 'PT / EN'; ?></span>
                        </li>
                    </ul>
            </div>
            </div>
            
            <div class="border-t border-secondary-dark mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-text-gray mb-4 md:mb-0">
                        &copy; 2024 Ghost Poet Bookstore. <?php echo ($idioma === 'pt') ? 'Todos os direitos reservados.' : 'All rights reserved.'; ?>
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-text-gray hover:text-accent-orange transition-colors duration-300 text-sm">
                            <?php echo ($idioma === 'pt') ? 'Política de Privacidade' : 'Privacy Policy'; ?>
                        </a>
                        <a href="#" class="text-text-gray hover:text-accent-orange transition-colors duration-300 text-sm">
                            <?php echo ($idioma === 'pt') ? 'Termos de Uso' : 'Terms of Use'; ?>
                        </a>
                        <a href="#" class="text-text-gray hover:text-accent-orange transition-colors duration-300 text-sm">
                            <?php echo ($idioma === 'pt') ? 'Suporte' : 'Support'; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

		<script>
        // Initialize Owl Carousel - Ultra Smooth
        $(document).ready(function() {
            // Books Carousel
            $('.owl-carousel').not('.poems-carousel').owlCarousel({
                loop: true,
                margin: 30,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
                smartSpeed: 1000,
                animateOut: 'fadeOut',
                animateIn: 'fadeIn',
                responsive: {
                    0: {
                        items: 1,
                        margin: 20
                    },
                    768: {
                        items: 2,
                        margin: 25
                    },
                    1024: {
                        items: 3,
                        margin: 30
                    }
                }
            });
            
            // Poems Carousel
            $('.poems-carousel').owlCarousel({
                loop: true,
                margin: 25,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                smartSpeed: 800,
                animateOut: 'slideOutUp',
                animateIn: 'slideInUp',
                responsive: {
                    0: {
                        items: 1,
                        margin: 15
                    },
                    640: {
                        items: 1,
                        margin: 20
                    },
                    768: {
                        items: 2,
                        margin: 25
                    },
                    1024: {
                        items: 3,
                        margin: 25
                    }
							}
						});
					});

        // Ultra smooth scrolling for navigation links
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
        
        // Advanced fade-in animation with stagger effect
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
					const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
							if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0) scale(1)';
                    }, index * 100); // Stagger animation
                }
            });
        }, observerOptions);
        
        // Observe cards with enhanced animations
        document.querySelectorAll('.book-card, .poem-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px) scale(0.95)';
            card.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });

        // Add floating animation to hero elements
        document.querySelectorAll('.float-animation').forEach((element, index) => {
            element.style.animationDelay = `${index * 0.5}s`;
        });

        // Add pulse effect to buttons on hover
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.animation = 'pulse 0.6s ease-in-out';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.animation = '';
            });
        });

        // Theme toggle functionality
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.getElementById('main-body');
        const isDarkMode = localStorage.getItem('theme') !== 'light';

        // Set initial theme
        if (isDarkMode) {
            body.classList.remove('light-gradient');
            body.classList.add('dark-gradient');
            themeToggle.innerHTML = '<i class="fas fa-sun text-sm"></i>';
				} else {
            body.classList.remove('dark-gradient');
            body.classList.add('light-gradient');
            themeToggle.innerHTML = '<i class="fas fa-moon text-sm"></i>';
        }

        // Toggle theme on button click
        themeToggle.addEventListener('click', function() {
            if (body.classList.contains('dark-gradient')) {
                // Switch to light mode
                body.classList.remove('dark-gradient');
                body.classList.add('light-gradient');
                this.innerHTML = '<i class="fas fa-moon text-sm"></i>';
                localStorage.setItem('theme', 'light');
            } else {
                // Switch to dark mode
                body.classList.remove('light-gradient');
                body.classList.add('dark-gradient');
                this.innerHTML = '<i class="fas fa-sun text-sm"></i>';
                localStorage.setItem('theme', 'dark');
				}
			});
		</script>
		</body>
</html>
