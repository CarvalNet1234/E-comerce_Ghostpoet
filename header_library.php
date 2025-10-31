<!-- Header -->
<header class="bg-black/90 backdrop-blur-sm border-b border-accent-orange/20 sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="index.php" class="flex items-center space-x-2">
                    <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-8 h-8">
                    <span class="text-xl font-bold text-accent-orange">Ghost Poet</span>
                </a>
            </div>
            
            <nav class="hidden md:flex items-center space-x-6">
                <a href="index.php" class="text-text-light hover:text-accent-orange transition-colors">
                    <?php echo ($idioma === 'pt') ? 'Início' : 'Home'; ?>
                </a>
                <a href="book-details.php" class="text-text-light hover:text-accent-orange transition-colors">
                    <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                </a>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <?php 
                        $nomeCompleto = $_SESSION['usuario_nome'] ?? '';
                        $partesNome = preg_split('/\s+/', trim($nomeCompleto));
                        $primeiroNome = $partesNome[0] ?? $nomeCompleto;
                    ?>
                    <span class="text-accent-orange font-semibold">
                        <i class="fas fa-user mr-1"></i>
                        <?php echo htmlspecialchars($primeiroNome); ?>
                    </span>
                    <a href="minha_biblioteca.php" class="text-text-light hover:text-accent-orange transition-colors">
                        <i class="fas fa-book-reader"></i>
                    </a>
                    <a href="carrinho.php" class="text-text-light hover:text-accent-orange transition-colors relative" title="Carrinho">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cartCount" class="absolute -top-2 -right-2 bg-accent-orange text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo obterContadorCarrinho($_SESSION['usuario_id']); ?>
                        </span>
                    </a>
                    <a href="logout.php" class="text-text-light hover:text-red-400 transition-colors" title="Logout" aria-label="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="bg-accent-orange text-white px-4 py-2 rounded-lg hover:bg-light-orange transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        <?php echo ($idioma === 'pt') ? 'Login' : 'Login'; ?>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</header>

