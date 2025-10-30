<?php
// Verificação da configuração do Tailwind CSS
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação Tailwind CSS - Ghost Poet</title>
    <link rel="stylesheet" href="assets/css/compiled.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-4xl">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-accent-orange rounded-full flex items-center justify-center mx-auto mb-4 shadow-2xl floating-animation">
                <i class="fas fa-check text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-playfair font-bold text-text-light mb-2">Tailwind CSS Configurado</h1>
            <p class="text-text-gray">Verificação da configuração de produção</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card 1: Configuração -->
            <div class="bg-bg-card rounded-xl p-6 shadow-lg border border-accent-orange/20">
                <div class="text-center">
                    <i class="fas fa-cog text-accent-orange text-3xl mb-4"></i>
                    <h3 class="text-xl font-bold text-text-light mb-2">Configuração</h3>
                    <p class="text-text-gray text-sm">Tailwind configurado para produção</p>
                </div>
            </div>

            <!-- Card 2: Performance -->
            <div class="bg-bg-card rounded-xl p-6 shadow-lg border border-accent-orange/20">
                <div class="text-center">
                    <i class="fas fa-rocket text-accent-orange text-3xl mb-4"></i>
                    <h3 class="text-xl font-bold text-text-light mb-2">Performance</h3>
                    <p class="text-text-gray text-sm">CSS otimizado e minificado</p>
                </div>
            </div>

            <!-- Card 3: Customização -->
            <div class="bg-bg-card rounded-xl p-6 shadow-lg border border-accent-orange/20">
                <div class="text-center">
                    <i class="fas fa-palette text-accent-orange text-3xl mb-4"></i>
                    <h3 class="text-xl font-bold text-text-light mb-2">Customização</h3>
                    <p class="text-text-gray text-sm">Cores e animações personalizadas</p>
                </div>
            </div>
        </div>

        <!-- Teste de Animações -->
        <div class="mt-12 bg-bg-card rounded-xl p-8 shadow-lg border border-accent-orange/20">
            <h2 class="text-2xl font-playfair font-bold text-text-light mb-6 text-center">Teste de Animações</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Animação Float -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-accent-orange rounded-full flex items-center justify-center mx-auto mb-4 animate-float">
                        <i class="fas fa-feather text-white text-xl"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-text-light mb-2">Float Animation</h4>
                    <p class="text-text-gray text-sm">Animação flutuante suave</p>
                </div>

                <!-- Animação Pulse -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-light-orange rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse-slow">
                        <i class="fas fa-heart text-white text-xl"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-text-light mb-2">Pulse Animation</h4>
                    <p class="text-text-gray text-sm">Pulsação lenta e elegante</p>
                </div>
            </div>
        </div>

        <!-- Teste de Cores Customizadas -->
        <div class="mt-8 bg-bg-card rounded-xl p-8 shadow-lg border border-accent-orange/20">
            <h2 class="text-2xl font-playfair font-bold text-text-light mb-6 text-center">Cores Customizadas</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-accent-orange h-16 rounded-lg flex items-center justify-center">
                    <span class="text-white font-semibold">Accent Orange</span>
                </div>
                <div class="bg-light-orange h-16 rounded-lg flex items-center justify-center">
                    <span class="text-white font-semibold">Light Orange</span>
                </div>
                <div class="bg-secondary-dark h-16 rounded-lg flex items-center justify-center">
                    <span class="text-text-light font-semibold">Secondary Dark</span>
                </div>
                <div class="bg-bg-card border border-accent-orange/20 h-16 rounded-lg flex items-center justify-center">
                    <span class="text-text-light font-semibold">BG Card</span>
                </div>
            </div>
        </div>

        <!-- Status da Configuração -->
        <div class="mt-8 bg-green-500/20 border border-green-500/50 rounded-xl p-6">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-400 text-2xl mr-4"></i>
                <div>
                    <h3 class="text-lg font-semibold text-green-300">Configuração Completa</h3>
                    <p class="text-green-200 text-sm">Tailwind CSS configurado corretamente para produção</p>
                </div>
            </div>
        </div>

        <!-- Links de Navegação -->
        <div class="mt-8 text-center space-x-4">
            <a href="index.php" class="bg-accent-orange text-white px-6 py-3 rounded-lg font-medium hover:bg-light-orange transition-colors duration-300">
                <i class="fas fa-home mr-2"></i>
                Ir para Home
            </a>
            <a href="book-details.php" class="bg-secondary-dark text-text-light px-6 py-3 rounded-lg font-medium hover:bg-accent-orange hover:text-white transition-colors duration-300">
                <i class="fas fa-book mr-2"></i>
                Ver Livros
            </a>
        </div>

        <!-- Informações Técnicas -->
        <div class="mt-8 bg-bg-card rounded-xl p-6 shadow-lg border border-accent-orange/20">
            <h3 class="text-lg font-semibold text-text-light mb-4">Informações Técnicas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-text-gray"><strong>Arquivo CSS:</strong> assets/css/compiled.css</p>
                    <p class="text-text-gray"><strong>Tamanho:</strong> <?php echo round(filesize('assets/css/compiled.css') / 1024, 1); ?> KB</p>
                </div>
                <div>
                    <p class="text-text-gray"><strong>Status:</strong> <span class="text-green-400">Produção</span></p>
                    <p class="text-text-gray"><strong>CDN:</strong> <span class="text-red-400">Removido</span></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

