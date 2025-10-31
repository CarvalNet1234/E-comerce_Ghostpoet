<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

$idioma = $_SESSION['idioma'] ?? 'pt';

// Textos
$textos = [
    'pt' => [
        'titulo' => 'Carrinho',
        'subtitle' => 'Seus itens selecionados',
        'item' => 'Item',
        'preco' => 'Preço',
        'quantidade' => 'Qtd',
        'subtotal' => 'Subtotal',
        'total' => 'Total',
        'continuar_comprando' => 'Continuar Comprando',
        'finalizar_compra' => 'Finalizar Compra',
        'limpar_carrinho' => 'Limpar Carrinho',
        'carrinho_vazio' => 'Seu carrinho está vazio',
        'adicionar_livros' => 'Adicionar Livros',
        'remover_item' => 'Remover Item',
        'atualizar' => 'Atualizar',
        'confirmar_limpeza' => 'Tem certeza que deseja limpar todo o carrinho?',
        'sim' => 'Sim',
        'nao' => 'Não',
        'item_removido' => 'Item removido com sucesso!',
        'erro_remover' => 'Não foi possível remover o item',
        'carrinho_limpo' => 'Carrinho limpo com sucesso!',
        'quantidade_atualizada' => 'Quantidade atualizada!',
        'itens' => 'itens',
        'item_singular' => 'item'
    ],
    'en' => [
        'titulo' => 'Cart',
        'subtitle' => 'Your selected items',
        'item' => 'Item',
        'preco' => 'Price',
        'quantidade' => 'Qty',
        'subtotal' => 'Subtotal',
        'total' => 'Total',
        'continuar_comprando' => 'Continue Shopping',
        'finalizar_compra' => 'Checkout',
        'limpar_carrinho' => 'Clear Cart',
        'carrinho_vazio' => 'Your cart is empty',
        'adicionar_livros' => 'Add Books',
        'remover_item' => 'Remove Item',
        'atualizar' => 'Update',
        'confirmar_limpeza' => 'Are you sure you want to clear the entire cart?',
        'sim' => 'Yes',
        'nao' => 'No',
        'item_removido' => 'Item removed successfully!',
        'carrinho_limpo' => 'Cart cleared successfully!',
        'quantidade_atualizada' => 'Quantity updated!',
        'erro_remover' => 'Could not remove the item',
        'itens' => 'items',
        'item_singular' => 'item'
    ]
];

$t = $textos[$idioma];

// Processar ações do carrinho
if ($_POST['action'] ?? '' === 'update_quantity') {
    $carrinho_id = (int)($_POST['carrinho_id'] ?? 0);
    $quantidade = (int)($_POST['quantidade'] ?? 1);
    
    if ($carrinho_id > 0 && $quantidade > 0 && $quantidade <= 99) {
        atualizarQuantidadeCarrinho($carrinho_id, $quantidade);
        $_SESSION['success_message'] = $t['quantidade_atualizada'];
    }
    header('Location: carrinho.php');
    exit();
}

if ($_POST['action'] ?? '' === 'remove_item') {
    $carrinho_id = (int)($_POST['carrinho_id'] ?? 0);
    
    error_log("CARRINHO remove_item: carrinho_id=" . $carrinho_id);
    if ($carrinho_id > 0) {
        $removed = removerDoCarrinho($carrinho_id);
        error_log("CARRINHO remove_item: removed=" . ($removed ? 'SIM' : 'NAO'));
        $_SESSION['success_message'] = $removed ? $t['item_removido'] : $t['erro_remover'];
    } else {
        error_log("CARRINHO remove_item: carrinho_id inválido");
        $_SESSION['success_message'] = $t['erro_remover'];
    }
    header('Location: carrinho.php');
    exit();
}

if ($_POST['action'] ?? '' === 'clear_cart') {
    if (isset($_SESSION['usuario_id'])) {
        limparCarrinho($_SESSION['usuario_id']);
        $_SESSION['success_message'] = $t['carrinho_limpo'];
    }
    header('Location: carrinho.php');
    exit();
}

// Obter itens do carrinho
$carrinho = obterCarrinho($_SESSION['usuario_id']);
$total = calcularTotalCarrinho($_SESSION['usuario_id']);

// Obter lista de capas disponíveis
$capas_disponiveis = [
    '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', '6.jpg', '7.jpg', '8.jpg', '9.jpg', '10.jpg',
    '11.jpg', '12.jpg', '13.jpg', '14.jpg', '15.jpg', '16.jpg', '2013.jpg', '2014.jpg', '2015.jpg', '2016.jpg',
    'A Três Vozes (1).jpg', 'Alliance_en-2010.jpg', 'Alma_en-2007.jpg', 'Alma_en-2008.jpg',
    'alma_grande_1.jpg', 'alma_grande_2.jpg', 'assinatura.jpg', 'Carta_en_2012.jpg', 'Ciclo-en_2008.jpg',
    'LIBERDDE.jpg', 'LINHA 10.jpg', 'LINHA 11.jpg', 'LINHA 12.jpg', 'LINHA 15.jpg',
    'Linha_en-2014.jpg', 'Linha_en-2015.jpg', 'Linha_en-2016.jpg', 'Linha_en-2017.jpg', 'Linha_en-2018.jpg',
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
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['titulo']; ?> - Ghost Poet</title>
    <link rel="stylesheet" href="assets/css/compiled.css">
    <link rel="icon" type="image/x-icon" href="logotipo/logotipo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Prevenir scroll horizontal */
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        
        .cart-container {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            min-height: 100vh;
        }
        
        /* Corrigir flickering no Safari */
        * {
            box-sizing: border-box;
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
        
        /* Ajustar layout mobile */
        @media (max-width: 768px) {
            .cart-item .flex {
                flex-wrap: wrap;
            }
            
            .cart-item .flex > div {
                margin-bottom: 0.5rem;
            }
        }
        
        /* Estabilizar elementos com animações */
        .book-card, .cart-item, .orange-button {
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
        .cart-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .cart-item:hover {
            box-shadow: 0 12px 32px rgba(0,0,0,0.12);
            transform: translateY(-4px);
        }
        .orange-icon {
            color: #f97316;
            transition: all 0.3s ease;
        }
        .orange-icon:hover {
            color: #ea580c;
            transform: scale(1.1);
        }
        .orange-button {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2);
        }
        .orange-button:hover {
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
        }
        .quantity-input {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .quantity-input:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }
        .header-cart {
            background: #000000;
            border-bottom: 1px solid #333333;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .success-message {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }
        
        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .header-cart {
                padding: 0.75rem 1rem;
            }
            
            .header-cart .text-white {
                font-size: 0.875rem;
            }
            
            .header-cart .text-orange-500 {
                font-size: 0.875rem;
            }
            
            .header-cart .text-red-400 {
                font-size: 0.75rem;
                padding: 0.25rem 0.5rem;
            }
        }
    </style>
</head>
<body class="cart-container">
    <!-- Header -->
    <header class="header-cart sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="index.php" class="flex items-center space-x-2">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-10 h-10">
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <?php 
                        $nomeCompleto = $_SESSION['usuario_nome'] ?? '';
                        $partesNome = preg_split('/\s+/', trim($nomeCompleto));
                        $primeiroNome = $partesNome[0] ?? $nomeCompleto;
                    ?>
                    <span class="text-white">
                        <i class="fas fa-user mr-2"></i>
                        <strong class="text-orange-500"><?php echo htmlspecialchars($primeiroNome); ?></strong>
                    </span>
                    <a href="logout.php" class="text-red-400 hover:text-red-300 transition-colors" title="Logout" aria-label="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold orange-icon mb-4">
                    <i class="fas fa-shopping-cart mr-3"></i>
                    <?php echo $t['titulo']; ?>
                </h1>
                <p class="text-gray-600 text-lg">
                    <?php echo $t['subtitle']; ?>
                </p>
            </div>

            <!-- Success Messages -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message px-6 py-4 mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <?php echo htmlspecialchars($_SESSION['success_message']); ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($carrinho)): ?>
                <!-- Cart Items -->
                <div class="grid gap-3 mb-6">
                    <?php foreach ($carrinho as $item): ?>
                        <div class="cart-item p-3 bg-white rounded-lg border border-gray-200">
                            <div class="flex items-center gap-3">
                                <!-- Book Cover -->
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-16 bg-gray-100 rounded-md flex items-center justify-center overflow-hidden">
                                        <?php 
                                        // Usar capa real se disponível, senão ícone
                                        $capa_url = getCapaByLanguage($item, $idioma, $capas_disponiveis);
                                        if ($capa_url && $capa_url !== 'capas/default.jpg') {
                                            echo '<img src="' . htmlspecialchars($capa_url) . '" alt="Capa do Livro" class="w-full h-full object-cover">';
                                        } else {
                                            echo '<i class="fas fa-book orange-icon text-sm"></i>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                
                                <!-- Book Info -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-semibold text-gray-900 mb-1 truncate">
                                        <?php 
                                        $titulo = $idioma === 'pt' 
                                            ? ($item['titulo_pt'] ?? $item['titulo_en'] ?? 'Título não disponível') 
                                            : ($item['titulo_en'] ?? $item['titulo_pt'] ?? 'Title not available');
                                        echo htmlspecialchars($titulo); 
                                        ?>
                                    </h3>
                                    <p class="text-xs text-gray-600 mb-1">
                                        ISBN: <?php echo htmlspecialchars($item['isbn'] ?? 'N/A'); ?>
                                    </p>
                                    <span class="text-sm font-bold orange-icon">
                                        €<?php echo number_format($item['preco'] ?? 0, 2); ?>
                                    </span>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="flex items-center space-x-1">
                                    <form method="POST" class="flex items-center space-x-1">
                                        <input type="hidden" name="action" value="update_quantity">
                                        <input type="hidden" name="carrinho_id" value="<?php echo $item['id']; ?>">
                                        
                                        <button type="submit" name="quantidade" value="<?php echo max(1, $item['quantidade'] - 1); ?>" 
                                                class="bg-gray-200 text-gray-700 w-6 h-6 rounded-full hover:bg-gray-300 transition-colors flex items-center justify-center">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        
                                        <span class="text-sm font-semibold text-gray-900 w-6 text-center">
                                            <?php echo max(1, (int)($item['quantidade'] ?? 1)); ?>
                                        </span>
                                        
                                        <button type="submit" name="quantidade" value="<?php echo min(99, $item['quantidade'] + 1); ?>" 
                                                class="orange-button text-white w-6 h-6 rounded-full flex items-center justify-center">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="text-right min-w-[60px]">
                                    <p class="text-sm font-bold text-gray-900">
                                        €<?php 
                                        $preco = (float)($item['preco'] ?? 0);
                                        $quantidade = (int)($item['quantidade'] ?? 1);
                                        echo number_format($preco * $quantidade, 2); 
                                        ?>
                                    </p>
                                </div>
                                
                                <!-- Remove Button -->
                                <div class="flex-shrink-0">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="remove_item">
                                        <input type="hidden" name="carrinho_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" 
                                                class="bg-white text-red-500 border border-red-500 w-8 h-8 rounded-full hover:bg-red-50 transition-colors flex items-center justify-center"
                                                title="<?php echo $t['remover_item']; ?>"
                                                onclick="return confirm('<?php echo $t['remover_item']; ?>?')">
                                            <i class="fas fa-trash text-red-500 text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Cart Summary -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold orange-icon">
                                    €<?php echo number_format($total, 2); ?>
                                </div>
                                <div class="text-sm text-gray-600"><?php echo $t['total']; ?></div>
                            </div>
                            <div class="text-sm text-gray-600">
                                <?php echo count($carrinho); ?> <?php echo (count($carrinho) === 1) ? $t['item_singular'] : $t['itens']; ?>
                            </div>
                        </div>
                        
                        <div class="flex flex-col md:flex-row gap-3">
                            <a href="index.php" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors text-center text-sm">
                                <i class="fas fa-arrow-left mr-2"></i>
                                <?php echo $t['continuar_comprando']; ?>
                            </a>
                            
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="clear_cart">
                                <button type="submit" 
                                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors text-sm"
                                        onclick="return confirm('<?php echo $t['confirmar_limpeza']; ?>')">
                                    <i class="fas fa-recycle mr-2"></i>
                                    <?php echo $t['limpar_carrinho']; ?>
                                </button>
                            </form>
                            
                            <a href="paypal_rest_checkout.php" class="orange-button text-white px-6 py-2 rounded-lg text-center font-semibold text-sm">
                                <i class="fab fa-paypal mr-2"></i>
                                <?php echo $t['finalizar_compra']; ?>
                            </a>
                            
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty Cart -->
                <div class="text-center py-16">
                    <div class="mx-auto w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mb-8">
                        <i class="fas fa-shopping-cart orange-icon text-6xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">
                        <?php echo $t['carrinho_vazio']; ?>
                    </h3>
                    <p class="text-gray-600 mb-8">
                        <?php echo ($idioma === 'pt') ? 'Adicione alguns livros ao seu carrinho para começar.' : 'Add some books to your cart to get started.'; ?>
                    </p>
                    <a href="book-details.php" class="orange-button text-white px-8 py-4 rounded-lg text-lg font-semibold">
                        <i class="fas fa-plus mr-2"></i>
                        <?php echo $t['adicionar_livros']; ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-black border-t border-gray-700 mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-10 h-10">
                    <span class="text-xl font-bold text-orange-500">Ghost Poet</span>
                </div>
                <p class="text-gray-300">
                    <?php echo ($idioma === 'pt') ? 'Universo de Poesia e Literatura' : 'Universe of Poetry and Literature'; ?>
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Auto-hide success messages
        setTimeout(() => {
            const messages = document.querySelectorAll('.success-message');
            messages.forEach(message => {
                message.style.opacity = '0';
                setTimeout(() => message.remove(), 300);
            });
        }, 3000);
    </script>
</body>
</html>