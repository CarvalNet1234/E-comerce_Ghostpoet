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
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bookstore CSS -->
    <link rel="stylesheet" href="css_bookstroe/style.css">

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
    <header class="header">
        <div class="header-1">
            <a href="#" class="logo"> <i class="fas fa-book"></i> Ghost Poet Bookstore </a>
            
            <form action="" class="search-form">
                <input type="search" name="" placeholder="<?php echo ($idioma === 'pt') ? 'buscar livros...' : 'search books...'; ?>" id="search-box">
                <label for="search-box" class="fas fa-search"></label>
            </form>
            
            <div class="icons">
                <div id="search-btn" class="fas fa-search"></div>
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-shopping-cart"></a>
                <div id="login-btn" class="fas fa-user"></div>
            </div>
        </div>
        
        <div class="header-2">
            <nav class="navbar">
                <a href="#home"><?php echo $textos[$idioma]['home']; ?></a>
                <a href="#featured"><?php echo ($idioma === 'pt') ? 'Destaques' : 'Featured'; ?></a>
                <a href="#arrivals"><?php echo ($idioma === 'pt') ? 'Novidades' : 'Arrivals'; ?></a>
                <a href="#reviews"><?php echo ($idioma === 'pt') ? 'Avaliações' : 'Reviews'; ?></a>
                <a href="#blogs"><?php echo ($idioma === 'pt') ? 'Blogs' : 'Blogs'; ?></a>
            </nav>
        </div>
    </header>
    
    <!-- Bottom Navbar -->
    <nav class="bottom-navbar">
        <a href="#home" class="fas fa-home"></a>
        <a href="#featured" class="fas fa-list"></a>
        <a href="#arrivals" class="fas fa-tags"></a>
        <a href="#reviews" class="fas fa-comments"></a>
        <a href="#blogs" class="fas fa-blog"></a>
    </nav>
    
    <!-- Login Form -->
    <div class="login-form-container">
        <div id="close-login-btn" class="fas fa-times"></div>
        <form action="login.php" method="POST">
            <h3><?php echo ($idioma === 'pt') ? 'Entrar' : 'Sign In'; ?></h3>
            <span><?php echo ($idioma === 'pt') ? 'email' : 'email'; ?></span>
            <input type="email" name="email" class="box" placeholder="<?php echo ($idioma === 'pt') ? 'digite seu email' : 'enter your email'; ?>" required>
            <span><?php echo ($idioma === 'pt') ? 'senha' : 'password'; ?></span>
            <input type="password" name="senha" class="box" placeholder="<?php echo ($idioma === 'pt') ? 'digite sua senha' : 'enter your password'; ?>" required>
            <div class="checkbox">
                <input type="checkbox" name="lembrar" id="remember-me">
                <label for="remember-me"> <?php echo ($idioma === 'pt') ? 'lembrar-me' : 'remember me'; ?></label>
            </div>
            <input type="submit" value="<?php echo ($idioma === 'pt') ? 'entrar' : 'sign in'; ?>" class="btn">
            <p><?php echo ($idioma === 'pt') ? 'esqueceu a senha?' : 'forget password?'; ?> <a href="#"><?php echo ($idioma === 'pt') ? 'clique aqui' : 'click here'; ?></a></p>
            <p><?php echo ($idioma === 'pt') ? 'não tem conta?' : "don't have an account?"; ?> <a href="cadastro.php"><?php echo ($idioma === 'pt') ? 'crie uma' : 'create one'; ?></a></p>
        </form>
    </div>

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

    <!-- Featured Books Section -->
    <section id="books" class="py-16">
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
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($livros as $livro): ?>
                        <div class="bg-bg-card/80 backdrop-blur-sm rounded-xl shadow-xl p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 h-full flex flex-col">
                            <div class="text-center mb-4 flex-grow">
                                <div class="w-full h-48 bg-accent-orange/20 rounded-lg border-2 border-accent-orange/30 mb-4 flex items-center justify-center">
                                    <i class="fas fa-book text-accent-orange text-4xl"></i>
                            </div>
                                <h3 class="text-lg font-inter font-bold text-text-light mb-2">
                                    <?php echo ($idioma === 'pt') ? 'Obra Literária' : 'Literary Work'; ?>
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
                                    <span class="text-text-gray text-xs">(4.5)</span>
                            </div>
                                <?php if (!empty($livro['isbn'])): ?>
                                    <p class="text-text-gray text-xs mb-3">ISBN: <?php echo htmlspecialchars($livro['isbn']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center justify-between mt-auto">
                                <span class="text-accent-orange font-bold text-lg"><?php echo ($idioma === 'pt') ? 'Grátis' : 'Free'; ?></span>
                                <a href="book-details.php?id=<?php echo $livro['id']; ?>&lang=<?php echo $idioma; ?>" class="bg-accent-orange text-white px-4 py-2 rounded-lg text-sm hover:bg-light-orange transition-all duration-300">
                                    <?php echo ($idioma === 'pt') ? 'Ver' : 'View'; ?>
                                </a>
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

    <!-- Featured Authors Section -->
    <section id="authors" class="py-16 bg-secondary-dark/20">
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
