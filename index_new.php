<?php
session_start();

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
$stmt = $pdo->prepare("SELECT * FROM livros ORDER BY id DESC LIMIT 8");
$stmt->execute();
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar poemas para a homepage
$stmt = $pdo->prepare("SELECT * FROM poemario ORDER BY id DESC LIMIT 6");
$stmt->execute();
$poemas = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        'digital_library' => 'Biblioteca Digital'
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
        'digital_library' => 'Digital Library'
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
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'playfair': ['Playfair Display', 'serif'],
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
        
        /* Light theme */
        .light-gradient {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 50%, #e9ecef 100%);
            min-height: 100vh;
            color: #1a1a1a;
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
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-bg-dark text-text-light font-inter dark-gradient" id="main-body">
    <!-- Header -->
    <header class="bg-bg-card/95 backdrop-blur-sm shadow-lg border-b border-accent-orange/20 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-accent-orange to-light-orange rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-book text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-inter font-bold text-text-light">Ghost Poet Bookstore</h1>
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
                    <a href="#authors" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo $textos[$idioma]['authors']; ?>
                    </a>
                    <a href="#about" class="text-text-light hover:text-accent-orange transition-colors duration-300 font-medium">
                        <?php echo $textos[$idioma]['about']; ?>
                    </a>
                </nav>
                
                <!-- Theme Toggle & Language & Login -->
                <div class="flex items-center space-x-3">
                    <!-- Theme Toggle -->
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
                    
                    <!-- Login Button -->
                    <button class="bg-secondary-dark text-text-light px-4 py-2 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300">
                        <?php echo $textos[$idioma]['login']; ?>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="bg-bg-card/50 py-3">
        <div class="container mx-auto px-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="index.php" class="text-text-gray hover:text-accent-orange transition-colors duration-300">
                    <?php echo $textos[$idioma]['home']; ?>
                </a>
                <i class="fas fa-chevron-right text-text-gray text-xs"></i>
                <span class="text-text-gray">
                    <?php echo ($idioma === 'pt') ? $textos[$idioma]['literature'] : $textos[$idioma]['literature']; ?>
                </span>
                <i class="fas fa-chevron-right text-text-gray text-xs"></i>
                <span class="text-text-light font-medium">
                    <?php echo ($idioma === 'pt') ? 'Obra Literária' : 'Literary Work'; ?>
                </span>
            </nav>
        </div>
    </div>

    <!-- Hero Banner -->
    <section id="home" class="bg-gradient-to-r from-accent-orange to-light-orange py-20">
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
    <section id="categories" class="py-16 bg-secondary-dark/20">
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

    <!-- Main Content -->
    <main class="py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column - Book Cover & Gallery -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6">
                        <!-- Main Book Cover -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <div class="text-center">
                                <img src="<?php echo htmlspecialchars($livro['capa_' . $idioma]); ?>" 
                                     alt="<?php echo ($idioma === 'pt') ? 'Capa do Livro' : 'Book Cover'; ?>" 
                                     class="w-full max-w-sm mx-auto h-96 object-cover rounded-lg shadow-2xl book-card">
                            </div>
                        </div>
                        
                        <!-- Book Gallery Thumbnails -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <h3 class="text-lg font-inter font-bold text-text-light mb-4">
                                <?php echo ($idioma === 'pt') ? 'Galeria' : 'Gallery'; ?>
                            </h3>
                            <div class="grid grid-cols-3 gap-3">
                                <div class="w-full h-20 bg-secondary-dark rounded-lg border-2 border-accent-orange/30 cursor-pointer hover:border-accent-orange transition-all duration-300"></div>
                                <div class="w-full h-20 bg-secondary-dark rounded-lg border border-accent-orange/20 cursor-pointer hover:border-accent-orange transition-all duration-300"></div>
                                <div class="w-full h-20 bg-secondary-dark rounded-lg border border-accent-orange/20 cursor-pointer hover:border-accent-orange transition-all duration-300"></div>
                                <div class="w-full h-20 bg-secondary-dark rounded-lg border border-accent-orange/20 cursor-pointer hover:border-accent-orange transition-all duration-300"></div>
                                <div class="w-full h-20 bg-secondary-dark rounded-lg border border-accent-orange/20 cursor-pointer hover:border-accent-orange transition-all duration-300"></div>
                                <div class="w-full h-20 bg-secondary-dark rounded-lg border border-accent-orange/20 cursor-pointer hover:border-accent-orange transition-all duration-300"></div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <h3 class="text-lg font-inter font-bold text-text-light mb-4">
                                <?php echo ($idioma === 'pt') ? 'Ações Rápidas' : 'Quick Actions'; ?>
                            </h3>
                            <div class="space-y-3">
                                <button class="w-full bg-accent-orange text-white py-3 rounded-lg font-medium hover:bg-light-orange transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-heart mr-2"></i>
                                    <?php echo ($idioma === 'pt') ? 'Adicionar aos Favoritos' : 'Add to Favorites'; ?>
                                </button>
                                <button class="w-full bg-secondary-dark text-text-light py-3 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-share-alt mr-2"></i>
                                    <?php echo ($idioma === 'pt') ? 'Compartilhar' : 'Share'; ?>
                                </button>
                                <button class="w-full bg-secondary-dark text-text-light py-3 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-bookmark mr-2"></i>
                                    <?php echo ($idioma === 'pt') ? 'Salvar para Depois' : 'Save for Later'; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Center Column - Book Details -->
                <div class="lg:col-span-1">
                    <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-8">
                        <!-- Title & Author -->
                        <div class="mb-6">
                            <h1 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-3">
                                <?php echo ($idioma === 'pt') ? 'Obra Literária' : 'Literary Work'; ?>
                            </h1>
                            <p class="text-xl text-accent-orange font-medium mb-4">
                                <?php echo $textos[$idioma]['ghost_poet']; ?>
                            </p>
                            
                            <!-- Rating -->
                            <div class="flex items-center space-x-2 mb-4">
                                <div class="flex text-accent-orange">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="text-text-gray text-sm">(4.5 - 128 <?php echo ($idioma === 'pt') ? 'avaliações' : 'reviews'; ?>)</span>
                            </div>
                        </div>
                        
                        <!-- Price Section -->
                        <div class="bg-secondary-dark/50 rounded-lg p-6 mb-6">
                            <div class="flex items-baseline space-x-3 mb-3">
                                <span class="text-4xl font-bold text-text-light">
                                    <?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?>
                                </span>
                                <span class="text-lg text-text-gray line-through">
                                    <?php echo ($idioma === 'pt') ? '€24.99' : '$24.99'; ?>
                                </span>
                                <span class="bg-accent-orange text-white px-2 py-1 rounded text-sm font-bold">
                                    <?php echo ($idioma === 'pt') ? '-100%' : '-100%'; ?>
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-accent-orange text-sm">
                                <i class="fas fa-gift"></i>
                                <span><?php echo ($idioma === 'pt') ? 'Oferta Especial - Acesso Digital Gratuito' : 'Special Offer - Free Digital Access'; ?></span>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="space-y-4 mb-8">
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button class="flex-1 bg-accent-orange text-white px-6 py-4 rounded-lg font-semibold hover:bg-light-orange transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    <?php echo $textos[$idioma]['add_to_cart']; ?>
                                </button>
                                <button class="flex-1 bg-secondary-dark text-text-light px-6 py-4 rounded-lg font-semibold border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center">
                                    <i class="fas fa-bolt mr-2"></i>
                                    <?php echo $textos[$idioma]['buy_now']; ?>
                                </button>
                            </div>
                            
                            <!-- Additional Purchase Options -->
                            <div class="grid grid-cols-2 gap-3">
                                <button class="bg-secondary-dark text-text-light py-3 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-download mr-2"></i>
                                    <?php echo ($idioma === 'pt') ? 'PDF' : 'PDF'; ?>
                                </button>
                                <button class="bg-secondary-dark text-text-light py-3 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-tablet-alt mr-2"></i>
                                    <?php echo ($idioma === 'pt') ? 'ePub' : 'ePub'; ?>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Synopsis -->
                        <div class="mb-8">
                            <h3 class="text-xl font-inter font-bold text-text-light mb-4 flex items-center">
                                <i class="fas fa-book-open mr-2 text-accent-orange"></i>
                                <?php echo $textos[$idioma]['synopsis']; ?>
                            </h3>
                            <div class="text-text-gray leading-relaxed space-y-4">
                                <p>
                                    <?php if ($idioma === 'pt'): ?>
                                        Esta obra literária apresenta uma coleção cuidadosamente selecionada de textos que exploram as profundezas da experiência humana através da linguagem poética e narrativa. Cada página revela uma jornada única através das palavras, convidando o leitor a uma reflexão profunda sobre a vida, o amor, a perda e a esperança.
                                    <?php else: ?>
                                        This literary work presents a carefully selected collection of texts that explore the depths of human experience through poetic and narrative language. Each page reveals a unique journey through words, inviting the reader to deep reflection on life, love, loss, and hope.
                                    <?php endif; ?>
                                </p>
                                <p>
                                    <?php if ($idioma === 'pt'): ?>
                                        Com uma abordagem contemporânea e uma sensibilidade artística refinada, esta obra transcende as barreiras convencionais da literatura, oferecendo uma experiência de leitura enriquecedora e transformadora.
                                    <?php else: ?>
                                        With a contemporary approach and refined artistic sensibility, this work transcends conventional literary boundaries, offering an enriching and transformative reading experience.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Key Features -->
                        <div class="mb-8">
                            <h3 class="text-xl font-inter font-bold text-text-light mb-4 flex items-center">
                                <i class="fas fa-star mr-2 text-accent-orange"></i>
                                <?php echo ($idioma === 'pt') ? 'Características Principais' : 'Key Features'; ?>
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-check-circle text-accent-orange"></i>
                                    <span class="text-text-gray"><?php echo ($idioma === 'pt') ? 'Acesso Imediato' : 'Instant Access'; ?></span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-check-circle text-accent-orange"></i>
                                    <span class="text-text-gray"><?php echo ($idioma === 'pt') ? 'Múltiplos Formatos' : 'Multiple Formats'; ?></span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-check-circle text-accent-orange"></i>
                                    <span class="text-text-gray"><?php echo ($idioma === 'pt') ? 'Dispositivos Móveis' : 'Mobile Devices'; ?></span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-check-circle text-accent-orange"></i>
                                    <span class="text-text-gray"><?php echo ($idioma === 'pt') ? 'Atualizações Gratuitas' : 'Free Updates'; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Additional Information -->
                <div class="lg:col-span-1">
                    <div class="space-y-6">
                        <!-- Book Information -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <h3 class="text-xl font-inter font-bold text-text-light mb-6 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-accent-orange"></i>
                                <?php echo ($idioma === 'pt') ? 'Informações do Livro' : 'Book Information'; ?>
                            </h3>
                            
                            <div class="space-y-4">
                                <!-- Publisher -->
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo $textos[$idioma]['publisher']; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        <?php echo $textos[$idioma]['ghost_poet']; ?>
                                    </span>
                                </div>
                                
                                <!-- ISBN -->
                                <?php if (!empty($livro['isbn'])): ?>
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo $textos[$idioma]['isbn']; ?>:
                                    </span>
                                    <span class="text-text-light font-mono text-sm">
                                        <?php echo htmlspecialchars($livro['isbn']); ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Language -->
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo $textos[$idioma]['language']; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        <?php echo ($idioma === 'pt') ? 'Português / Inglês' : 'Portuguese / English'; ?>
                                    </span>
                                </div>
                                
                                <!-- Publication Date -->
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo $textos[$idioma]['publication_date']; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        Janeiro 2024
                                    </span>
                                </div>
                                
                                <!-- Category -->
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo $textos[$idioma]['category']; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        <?php echo ($idioma === 'pt') ? $textos[$idioma]['literature'] : $textos[$idioma]['literature']; ?>
                                    </span>
                                </div>
                                
                                <!-- Format -->
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo ($idioma === 'pt') ? 'Formato' : 'Format'; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        Digital (PDF, ePub)
                                    </span>
                                </div>
                                
                                <!-- Pages -->
                                <div class="flex justify-between items-center py-3 border-b border-secondary-dark">
                                    <span class="text-text-gray font-medium">
                                        <?php echo ($idioma === 'pt') ? 'Páginas' : 'Pages'; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        150+
                                    </span>
                                </div>
                                
                                <!-- File Size -->
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-text-gray font-medium">
                                        <?php echo ($idioma === 'pt') ? 'Tamanho' : 'File Size'; ?>:
                                    </span>
                                    <span class="text-text-light">
                                        2.5 MB
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Customer Reviews Summary -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <h3 class="text-xl font-inter font-bold text-text-light mb-4 flex items-center">
                                <i class="fas fa-comments mr-2 text-accent-orange"></i>
                                <?php echo ($idioma === 'pt') ? 'Avaliações' : 'Reviews'; ?>
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-text-gray">5 ★</span>
                                    <div class="flex-1 mx-3 bg-secondary-dark rounded-full h-2">
                                        <div class="bg-accent-orange h-2 rounded-full" style="width: 75%"></div>
                                    </div>
                                    <span class="text-text-light text-sm">75%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-text-gray">4 ★</span>
                                    <div class="flex-1 mx-3 bg-secondary-dark rounded-full h-2">
                                        <div class="bg-accent-orange h-2 rounded-full" style="width: 20%"></div>
                                    </div>
                                    <span class="text-text-light text-sm">20%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-text-gray">3 ★</span>
                                    <div class="flex-1 mx-3 bg-secondary-dark rounded-full h-2">
                                        <div class="bg-accent-orange h-2 rounded-full" style="width: 3%"></div>
                                    </div>
                                    <span class="text-text-light text-sm">3%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-text-gray">2 ★</span>
                                    <div class="flex-1 mx-3 bg-secondary-dark rounded-full h-2">
                                        <div class="bg-accent-orange h-2 rounded-full" style="width: 1%"></div>
                                    </div>
                                    <span class="text-text-light text-sm">1%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-text-gray">1 ★</span>
                                    <div class="flex-1 mx-3 bg-secondary-dark rounded-full h-2">
                                        <div class="bg-accent-orange h-2 rounded-full" style="width: 1%"></div>
                                    </div>
                                    <span class="text-text-light text-sm">1%</span>
                                </div>
                            </div>
                            <button class="w-full mt-4 bg-secondary-dark text-text-light py-2 rounded-lg font-medium border border-accent-orange/30 hover:bg-accent-orange hover:text-white transition-all duration-300">
                                <?php echo ($idioma === 'pt') ? 'Ver Todas as Avaliações' : 'View All Reviews'; ?>
                            </button>
                        </div>
                        
                        <!-- Social Share -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <h4 class="text-text-light font-bold mb-4 flex items-center">
                                <i class="fas fa-share-alt mr-2 text-accent-orange"></i>
                                <?php echo ($idioma === 'pt') ? 'Compartilhar' : 'Share'; ?>
                            </h4>
                            <div class="grid grid-cols-2 gap-3">
                                <button class="w-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center text-white hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 py-3">
                                    <i class="fab fa-facebook-f mr-2"></i>
                                    Facebook
                                </button>
                                <button class="w-full bg-gradient-to-r from-blue-400 to-blue-500 rounded-lg flex items-center justify-center text-white hover:from-blue-500 hover:to-blue-600 transition-all duration-300 transform hover:scale-105 py-3">
                                    <i class="fab fa-twitter mr-2"></i>
                                    Twitter
                                </button>
                                <button class="w-full bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center text-white hover:from-red-600 hover:to-red-700 transition-all duration-300 transform hover:scale-105 py-3">
                                    <i class="fab fa-instagram mr-2"></i>
                                    Instagram
                                </button>
                                <button class="w-full bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center text-white hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:scale-105 py-3">
                                    <i class="fab fa-whatsapp mr-2"></i>
                                    WhatsApp
                                </button>
                            </div>
                        </div>
                        
                        <!-- Related Books -->
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                            <h4 class="text-text-light font-bold mb-4 flex items-center">
                                <i class="fas fa-book mr-2 text-accent-orange"></i>
                                <?php echo ($idioma === 'pt') ? 'Livros Relacionados' : 'Related Books'; ?>
                            </h4>
                            <div class="space-y-3">
                                <div class="flex items-center space-x-3 p-3 bg-secondary-dark/50 rounded-lg hover:bg-secondary-dark transition-all duration-300 cursor-pointer">
                                    <div class="w-12 h-16 bg-accent-orange/20 rounded border"></div>
                                    <div class="flex-1">
                                        <h5 class="text-text-light font-medium text-sm"><?php echo ($idioma === 'pt') ? 'Poemas Contemporâneos' : 'Contemporary Poems'; ?></h5>
                                        <p class="text-text-gray text-xs"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                                        <p class="text-accent-orange text-sm font-bold"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 p-3 bg-secondary-dark/50 rounded-lg hover:bg-secondary-dark transition-all duration-300 cursor-pointer">
                                    <div class="w-12 h-16 bg-accent-orange/20 rounded border"></div>
                                    <div class="flex-1">
                                        <h5 class="text-text-light font-medium text-sm"><?php echo ($idioma === 'pt') ? 'Versos da Alma' : 'Soul Verses'; ?></h5>
                                        <p class="text-text-gray text-xs"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                                        <p class="text-accent-orange text-sm font-bold"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Related Products Section -->
    <section class="py-16 bg-secondary-dark/30">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                    <?php echo ($idioma === 'pt') ? 'Você Também Pode Gostar' : 'You Might Also Like'; ?>
                </h2>
                <p class="text-text-gray max-w-2xl mx-auto">
                    <?php echo ($idioma === 'pt') ? 'Descubra outras obras que podem interessar você' : 'Discover other works that might interest you'; ?>
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Related Book 1 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-center mb-4">
                        <div class="w-full h-48 bg-accent-orange/20 rounded-lg border-2 border-accent-orange/30 mb-4"></div>
                        <h3 class="text-lg font-inter font-bold text-text-light mb-2">
                            <?php echo ($idioma === 'pt') ? 'Poemas do Crepúsculo' : 'Twilight Poems'; ?>
                        </h3>
                        <p class="text-accent-orange text-sm mb-2"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                        <div class="flex items-center justify-center space-x-1 mb-3">
                            <div class="flex text-accent-orange text-sm">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-text-gray text-xs">(4.8)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-accent-orange font-bold text-lg"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></span>
                            <button class="bg-accent-orange text-white px-4 py-2 rounded-lg text-sm hover:bg-light-orange transition-all duration-300">
                                <?php echo ($idioma === 'pt') ? 'Ver' : 'View'; ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Related Book 2 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-center mb-4">
                        <div class="w-full h-48 bg-accent-orange/20 rounded-lg border-2 border-accent-orange/30 mb-4"></div>
                        <h3 class="text-lg font-inter font-bold text-text-light mb-2">
                            <?php echo ($idioma === 'pt') ? 'Versos Noturnos' : 'Night Verses'; ?>
                        </h3>
                        <p class="text-accent-orange text-sm mb-2"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                        <div class="flex items-center justify-center space-x-1 mb-3">
                            <div class="flex text-accent-orange text-sm">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="text-text-gray text-xs">(4.6)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-accent-orange font-bold text-lg"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></span>
                            <button class="bg-accent-orange text-white px-4 py-2 rounded-lg text-sm hover:bg-light-orange transition-all duration-300">
                                <?php echo ($idioma === 'pt') ? 'Ver' : 'View'; ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Related Book 3 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-center mb-4">
                        <div class="w-full h-48 bg-accent-orange/20 rounded-lg border-2 border-accent-orange/30 mb-4"></div>
                        <h3 class="text-lg font-inter font-bold text-text-light mb-2">
                            <?php echo ($idioma === 'pt') ? 'Sonhos em Prosa' : 'Dreams in Prose'; ?>
                        </h3>
                        <p class="text-accent-orange text-sm mb-2"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                        <div class="flex items-center justify-center space-x-1 mb-3">
                            <div class="flex text-accent-orange text-sm">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-text-gray text-xs">(4.9)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-accent-orange font-bold text-lg"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></span>
                            <button class="bg-accent-orange text-white px-4 py-2 rounded-lg text-sm hover:bg-light-orange transition-all duration-300">
                                <?php echo ($idioma === 'pt') ? 'Ver' : 'View'; ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Related Book 4 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-center mb-4">
                        <div class="w-full h-48 bg-accent-orange/20 rounded-lg border-2 border-accent-orange/30 mb-4"></div>
                        <h3 class="text-lg font-inter font-bold text-text-light mb-2">
                            <?php echo ($idioma === 'pt') ? 'Palavras Silenciosas' : 'Silent Words'; ?>
                        </h3>
                        <p class="text-accent-orange text-sm mb-2"><?php echo $textos[$idioma]['ghost_poet']; ?></p>
                        <div class="flex items-center justify-center space-x-1 mb-3">
                            <div class="flex text-accent-orange text-sm">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <span class="text-text-gray text-xs">(4.3)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-accent-orange font-bold text-lg"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></span>
                            <button class="bg-accent-orange text-white px-4 py-2 rounded-lg text-sm hover:bg-light-orange transition-all duration-300">
                                <?php echo ($idioma === 'pt') ? 'Ver' : 'View'; ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-16 bg-gradient-to-r from-accent-orange to-light-orange">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-white mb-4">
                    <?php echo ($idioma === 'pt') ? 'Fique Atualizado' : 'Stay Updated'; ?>
                </h2>
                <p class="text-xl text-white/90 mb-8">
                    <?php echo ($idioma === 'pt') ? 'Receba as últimas novidades e lançamentos diretamente no seu email' : 'Get the latest news and releases delivered directly to your email'; ?>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" placeholder="<?php echo ($idioma === 'pt') ? 'Seu email' : 'Your email'; ?>" 
                           class="flex-1 px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-white/50 focus:outline-none">
                    <button class="bg-white text-accent-orange px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300">
                        <?php echo ($idioma === 'pt') ? 'Inscrever' : 'Subscribe'; ?>
                    </button>
                </div>
                <p class="text-white/70 text-sm mt-4">
                    <?php echo ($idioma === 'pt') ? 'Prometemos não enviar spam. Cancele a qualquer momento.' : 'We promise not to spam. Unsubscribe at any time.'; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-text-light mb-4">
                    <?php echo ($idioma === 'pt') ? 'O Que Nossos Leitores Dizem' : 'What Our Readers Say'; ?>
                </h2>
                <p class="text-text-gray max-w-2xl mx-auto">
                    <?php echo ($idioma === 'pt') ? 'Depoimentos reais de quem já leu nossas obras' : 'Real testimonials from those who have read our works'; ?>
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Review 1 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex text-accent-orange mr-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Há 2 dias' : '2 days ago'; ?></span>
                    </div>
                    <p class="text-text-gray mb-4 italic">
                        <?php echo ($idioma === 'pt') ? '"Uma obra que toca a alma. Cada verso é uma descoberta, cada palavra carrega emoção. Recomendo vivamente!"' : '"A work that touches the soul. Every verse is a discovery, every word carries emotion. I highly recommend it!"'; ?>
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-accent-orange rounded-full flex items-center justify-center text-white font-bold mr-3">
                            M
                        </div>
                        <div>
                            <h4 class="text-text-light font-semibold">Maria Silva</h4>
                            <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Leitora' : 'Reader'; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Review 2 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex text-accent-orange mr-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Há 1 semana' : '1 week ago'; ?></span>
                    </div>
                    <p class="text-text-gray mb-4 italic">
                        <?php echo ($idioma === 'pt') ? '"A profundidade dos textos é impressionante. Uma experiência literária única que vale cada minuto de leitura."' : '"The depth of the texts is impressive. A unique literary experience that is worth every minute of reading."'; ?>
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-accent-orange rounded-full flex items-center justify-center text-white font-bold mr-3">
                            J
                        </div>
                        <div>
                            <h4 class="text-text-light font-semibold">João Santos</h4>
                            <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Crítico Literário' : 'Literary Critic'; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Review 3 -->
                <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex text-accent-orange mr-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Há 3 dias' : '3 days ago'; ?></span>
                    </div>
                    <p class="text-text-gray mb-4 italic">
                        <?php echo ($idioma === 'pt') ? '"Simplesmente magnífico! A forma como as palavras fluem e se conectam é pura arte. Uma obra-prima!"' : '"Simply magnificent! The way the words flow and connect is pure art. A masterpiece!"'; ?>
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-accent-orange rounded-full flex items-center justify-center text-white font-bold mr-3">
                            A
                        </div>
                        <div>
                            <h4 class="text-text-light font-semibold">Ana Costa</h4>
                            <p class="text-text-gray text-sm"><?php echo ($idioma === 'pt') ? 'Escritora' : 'Writer'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary-dark text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h5 class="text-xl font-playfair font-bold mb-4 text-accent-orange">Ghost Poet</h5>
                    <p class="text-text-gray leading-relaxed">
                        <?php echo ($idioma === 'pt') ? 'Explorando a beleza das palavras através da poesia e literatura digital.' : 'Exploring the beauty of words through digital poetry and literature.'; ?>
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h5 class="text-xl font-playfair font-bold mb-4 text-accent-orange">
                        <?php echo ($idioma === 'pt') ? 'Links Rápidos' : 'Quick Links'; ?>
                    </h5>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo $textos[$idioma]['home']; ?></a></li>
                        <li><a href="#categories" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo $textos[$idioma]['categories']; ?></a></li>
                        <li><a href="#authors" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo $textos[$idioma]['authors']; ?></a></li>
                        <li><a href="#about" class="text-text-gray hover:text-accent-orange transition-colors duration-300"><?php echo $textos[$idioma]['about']; ?></a></li>
                    </ul>
                </div>
                
                <!-- Social Media -->
                <div>
                    <h5 class="text-xl font-playfair font-bold mb-4 text-accent-orange">
                        <?php echo ($idioma === 'pt') ? 'Redes Sociais' : 'Social Media'; ?>
                    </h5>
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
            </div>
            
            <div class="border-t border-secondary-dark mt-8 pt-8 text-center">
                <p class="text-text-gray">
                    &copy; 2024 Ghost Poet. <?php echo ($idioma === 'pt') ? 'Todos os direitos reservados.' : 'All rights reserved.'; ?>
                </p>
            </div>
        </div>
    </footer>

    <script>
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
