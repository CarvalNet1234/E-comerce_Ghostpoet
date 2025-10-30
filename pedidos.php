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
        'titulo' => 'Meus Pedidos',
        'subtitle' => 'Histórico de suas compras',
        'perfil' => 'Perfil',
        'pedidos' => 'Pedidos',
        'numero_pedido' => 'Pedido',
        'data' => 'Data',
        'status' => 'Status',
        'total' => 'Total',
        'itens' => 'itens',
        'ver_detalhes' => 'Ver Detalhes',
        'criar_pedido' => 'Criar Pedido',
        'carrinho_vazio' => 'Seu carrinho está vazio',
        'adicionar_livros' => 'Adicionar Livros',
        'cancelar' => 'Cancelar',
        'confirmar_cancelamento' => 'Tem certeza que deseja cancelar este pedido?',
        'pedido_cancelado' => 'Pedido cancelado com sucesso!',
        'pedido_criado' => 'Pedido criado com sucesso!',
        'erro_cancelamento' => 'Erro ao cancelar pedido.',
        'erro_criacao' => 'Erro ao criar pedido.',
        'informacoes_pessoais' => 'Informações Pessoais',
        'nome' => 'Nome',
        'email' => 'Email',
        'telefone' => 'Telefone',
        'endereco' => 'Endereço',
        'cidade' => 'Cidade',
        'codigo_postal' => 'Código Postal',
        'total_pedidos' => 'Total de Pedidos',
        'total_gasto' => 'Total Gasto',
        'membro_desde' => 'Membro Desde',
        'sem_pedidos' => 'Nenhum pedido encontrado',
        'criar_primeiro_pedido' => 'Criar Primeiro Pedido'
    ],
    'en' => [
        'titulo' => 'My Orders',
        'subtitle' => 'Your purchase history',
        'perfil' => 'Profile',
        'pedidos' => 'Orders',
        'numero_pedido' => 'Order',
        'data' => 'Date',
        'status' => 'Status',
        'total' => 'Total',
        'itens' => 'items',
        'ver_detalhes' => 'View Details',
        'criar_pedido' => 'Create Order',
        'carrinho_vazio' => 'Your cart is empty',
        'adicionar_livros' => 'Add Books',
        'cancelar' => 'Cancel',
        'confirmar_cancelamento' => 'Are you sure you want to cancel this order?',
        'pedido_cancelado' => 'Order cancelled successfully!',
        'pedido_criado' => 'Order created successfully!',
        'erro_cancelamento' => 'Error cancelling order.',
        'erro_criacao' => 'Error creating order.',
        'informacoes_pessoais' => 'Personal Information',
        'nome' => 'Name',
        'email' => 'Email',
        'telefone' => 'Phone',
        'endereco' => 'Address',
        'cidade' => 'City',
        'codigo_postal' => 'Postal Code',
        'total_pedidos' => 'Total Orders',
        'total_gasto' => 'Total Spent',
        'membro_desde' => 'Member Since',
        'sem_pedidos' => 'No orders found',
        'criar_primeiro_pedido' => 'Create First Order'
    ]
];

$t = $textos[$idioma];

// Processar ações
if ($_POST['action'] ?? '' === 'create_order') {
    try {
        $carrinho = obterCarrinho($_SESSION['usuario_id']);
        if (empty($carrinho)) {
            $_SESSION['error_message'] = $t['carrinho_vazio'];
        } else {
            $total = calcularTotalCarrinho($_SESSION['usuario_id']);
            $pdo = getPDO();
            
            $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status, data_pedido) VALUES (?, ?, 'pendente', NOW())");
            $stmt->execute([$_SESSION['usuario_id'], $total]);
            $pedido_id = $pdo->lastInsertId();
            
            foreach ($carrinho as $item) {
                $stmt = $pdo->prepare("INSERT INTO pedido_itens (pedido_id, livro_id, quantidade, preco) VALUES (?, ?, ?, ?)");
                $stmt->execute([$pedido_id, $item['livro_id'], $item['quantidade'], $item['preco']]);
            }
            
            limparCarrinho($_SESSION['usuario_id']);
            $_SESSION['success_message'] = $t['pedido_criado'];
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $t['erro_criacao'];
    }
    header('Location: pedidos.php');
    exit();
}

if ($_POST['action'] ?? '' === 'cancel_order') {
    try {
        $pedido_id = (int)$_POST['pedido_id'];
        $pdo = getPDO();
        $stmt = $pdo->prepare("UPDATE pedidos SET status = 'cancelado' WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$pedido_id, $_SESSION['usuario_id']]);
        $_SESSION['success_message'] = $t['pedido_cancelado'];
    } catch (Exception $e) {
        $_SESSION['error_message'] = $t['erro_cancelamento'];
    }
    header('Location: pedidos.php');
    exit();
}

// Obter pedidos do usuário com mais detalhes
$pdo = getPDO();
$stmt = $pdo->prepare("
    SELECT p.*, 
           COUNT(pi.id) as total_itens,
           GROUP_CONCAT(DISTINCT l.titulo_pt SEPARATOR ', ') as titulos_pt,
           GROUP_CONCAT(DISTINCT l.titulo_en SEPARATOR ', ') as titulos_en
    FROM pedidos p 
    LEFT JOIN pedido_itens pi ON p.id = pi.pedido_id 
    LEFT JOIN livros l ON pi.livro_id = l.id
    WHERE p.usuario_id = ? 
    GROUP BY p.id 
    ORDER BY p.data_pedido DESC
");
$stmt->execute([$_SESSION['usuario_id']]);
$pedidos = $stmt->fetchAll();

// Verificar se há itens no carrinho para criar pedido
$total_carrinho = calcularTotalCarrinho($_SESSION['usuario_id']);
$pode_criar_pedido = $total_carrinho > 0;

// Obter dados do usuário para o perfil
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

// Garantir que o usuário existe
if (!$usuario) {
    header('Location: login.php');
    exit();
}

// Calcular estatísticas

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
        .orders-container {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            min-height: 100vh;
        }
        .profile-sidebar {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }
        .orders-main {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }
        .order-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .order-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        .orange-icon {
            color: #f97316;
        }
        .orange-button {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2);
        }
        .orange-button:hover {
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.3);
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pendente { background: #fef3c7; color: #92400e; }
        .status-processando { background: #dbeafe; color: #1e40af; }
        .status-enviado { background: #d1fae5; color: #065f46; }
        .status-entregue { background: #d1fae5; color: #065f46; }
        .status-cancelado { background: #fee2e2; color: #991b1b; }
        .header-orders {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .success-message {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }
        .error-message {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
    </style>
</head>
<body class="orders-container">
    <!-- Header -->
    <header class="header-orders sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="index.php" class="flex items-center space-x-2">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-8 h-8">
                        <span class="text-xl font-bold orange-icon">Ghost Poet</span>
                    </a>
                </div>
                
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="text-gray-600 hover:orange-icon transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Início' : 'Home'; ?>
                    </a>
                    <a href="book-details.php" class="text-gray-600 hover:orange-icon transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                    <a href="carrinho.php" class="text-gray-600 hover:orange-icon transition-colors relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cartCount" class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo obterContadorCarrinho($_SESSION['usuario_id']); ?>
                        </span>
                    </a>
                    <a href="pedidos.php" class="orange-icon font-semibold">
                        <?php echo ($idioma === 'pt') ? 'Pedidos' : 'Orders'; ?>
                    </a>
                    <a href="perfil.php" class="text-gray-600 hover:orange-icon transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Perfil' : 'Profile'; ?>
                    </a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">
                        <?php echo ($idioma === 'pt') ? 'Olá' : 'Hello'; ?>, 
                        <strong class="orange-icon"><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>
                    </span>
                    <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Sair' : 'Logout'; ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold orange-icon mb-4">
                    <i class="fas fa-receipt mr-3"></i>
                    <?php echo $t['titulo']; ?>
                </h1>
                <p class="text-gray-600 text-lg">
                    <?php echo $t['subtitle']; ?>
                </p>
            </div>

            <!-- Messages -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message px-6 py-4 mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <?php echo htmlspecialchars($_SESSION['success_message']); ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="error-message px-6 py-4 mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <?php echo htmlspecialchars($_SESSION['error_message']); ?>
                    <?php unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Profile Sidebar -->
                <div class="lg:col-span-1">
                    <div class="profile-sidebar p-6 sticky top-24">
                        <h2 class="text-xl font-semibold orange-icon mb-4">
                            <i class="fas fa-user mr-2"></i>
                            <?php echo $t['perfil']; ?>
                        </h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-medium text-gray-500"><?php echo $t['nome']; ?></label>
                                <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($usuario['nome']); ?></p>
                            </div>
                            
                            <div>
                                <label class="text-sm font-medium text-gray-500"><?php echo $t['email']; ?></label>
                                <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($usuario['email']); ?></p>
                            </div>
                            
                            <?php if (!empty($usuario['telefone'])): ?>
                            <div>
                                <label class="text-sm font-medium text-gray-500"><?php echo $t['telefone']; ?></label>
                                <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($usuario['telefone']); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($usuario['cidade'])): ?>
                            <div>
                                <label class="text-sm font-medium text-gray-500"><?php echo $t['cidade']; ?></label>
                                <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($usuario['cidade']); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($usuario['endereco'])): ?>
                            <div>
                                <label class="text-sm font-medium text-gray-500"><?php echo $t['endereco']; ?></label>
                                <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($usuario['endereco']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="border-t border-gray-200 mt-6 pt-6">
                          
                            
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600"><?php echo $t['total_pedidos']; ?>:</span>
                                   
                                
                                <div class="flex justify-between">
                                    <span class="text-gray-600"><?php echo $t['total_gasto']; ?>:</span>
                                    
                                </div>
                                
                                <div class="flex justify-between">
                                    <span class="text-gray-600"><?php echo $t['membro_desde']; ?>:</span>
                                    <span class="font-semibold text-gray-900"><?php echo date('d/m/Y', strtotime($usuario['criado_em'])); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Main Content -->
                <div class="lg:col-span-3">
                    <div class="orders-main p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-semibold orange-icon">
                                <i class="fas fa-receipt mr-2"></i>
                                <?php echo $t['pedidos']; ?>
                            </h2>
                            
                            <?php if ($pode_criar_pedido): ?>
                                <form method="POST" class="inline">
                                    <input type="hidden" name="action" value="create_order">
                                    <button type="submit" class="orange-button text-white px-6 py-3 rounded-lg font-semibold">
                                        <i class="fas fa-plus mr-2"></i>
                                        <?php echo $t['criar_pedido']; ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($pedidos)): ?>
                            <div class="space-y-4">
                                <?php foreach ($pedidos as $pedido): ?>
                                    <div class="order-card p-4">
                                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                            <!-- Order Info -->
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-4 mb-2">
                                                    <h3 class="text-lg font-semibold text-gray-900">
                                                        <?php echo $t['numero_pedido']; ?> #<?php echo $pedido['id']; ?>
                                                    </h3>
                                                    <span class="status-badge status-<?php echo $pedido['status']; ?>">
                                                        <?php echo ucfirst($pedido['status']); ?>
                                                    </span>
                                                </div>
                                                
                                                <p class="text-sm text-gray-600 mb-2">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?>
                                                </p>
                                                
                                                <div class="text-sm text-gray-600 mb-2">
                                                    <strong><?php echo ($idioma === 'pt') ? 'Livros:' : 'Books:'; ?></strong>
                                                    <?php 
                                                    $titulos = ($idioma === 'pt') ? $pedido['titulos_pt'] : $pedido['titulos_en'];
                                                    echo htmlspecialchars(substr($titulos, 0, 80)) . (strlen($titulos) > 80 ? '...' : '');
                                                    ?>
                                                </div>
                                                
                                                <div class="flex items-center space-x-4 text-sm text-gray-600">
                                                    <span><?php echo $pedido['total_itens']; ?> <?php echo $t['itens']; ?></span>
                                                    <span class="font-semibold text-lg orange-icon">
                                                        €<?php echo number_format($pedido['total'], 2); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <!-- Actions -->
                                            <div class="flex space-x-2">
                                                <button onclick="verDetalhes(<?php echo $pedido['id']; ?>)" 
                                                        class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                                    <i class="fas fa-eye mr-1"></i>
                                                    <?php echo $t['ver_detalhes']; ?>
                                                </button>
                                                
                                                <?php if ($pedido['status'] === 'pendente'): ?>
                                                    <form method="POST" class="inline">
                                                        <input type="hidden" name="action" value="cancel_order">
                                                        <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                                                        <button type="submit" 
                                                                class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors text-sm"
                                                                onclick="return confirm('<?php echo $t['confirmar_cancelamento']; ?>')">
                                                            <i class="fas fa-times mr-1"></i>
                                                            <?php echo $t['cancelar']; ?>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <!-- No Orders -->
                            <div class="text-center py-16">
                                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                                    <i class="fas fa-receipt orange-icon text-4xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">
                                    <?php echo $t['sem_pedidos']; ?>
                                </h3>
                                <p class="text-gray-600 mb-8">
                                    <?php echo ($idioma === 'pt') ? 'Você ainda não fez nenhum pedido.' : 'You haven\'t made any orders yet.'; ?>
                                </p>
                                <a href="book-details.php" class="orange-button text-white px-8 py-3 rounded-lg text-lg font-semibold">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    <?php echo $t['criar_primeiro_pedido']; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-8 h-8">
                    <span class="text-xl font-bold orange-icon">Ghost Poet</span>
                </div>
                <p class="text-gray-600">
                    <?php echo ($idioma === 'pt') ? 'Universo de Poesia e Literatura' : 'Universe of Poetry and Literature'; ?>
                </p>
            </div>
        </div>
    </footer>

    <!-- Modal para detalhes do pedido -->
    <div id="detalhesModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[80vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold orange-icon">
                        <?php echo ($idioma === 'pt') ? 'Detalhes do Pedido' : 'Order Details'; ?>
                    </h3>
                    <button onclick="fecharDetalhes()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="detalhesConteudo" class="space-y-4">
                    <!-- Conteúdo será carregado via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function verDetalhes(pedidoId) {
            document.getElementById('detalhesModal').classList.remove('hidden');
            document.getElementById('detalhesConteudo').innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin orange-icon text-2xl"></i></div>';
            
            fetch(`get_order_details.php?pedido_id=${pedidoId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('detalhesConteudo').innerHTML = data.html;
                    } else {
                        document.getElementById('detalhesConteudo').innerHTML = '<div class="text-center py-8 text-red-600">Erro ao carregar detalhes</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('detalhesConteudo').innerHTML = '<div class="text-center py-8 text-red-600">Erro de conexão</div>';
                });
        }
        
        function fecharDetalhes() {
            document.getElementById('detalhesModal').classList.add('hidden');
        }
        
        // Fechar modal clicando fora
        document.getElementById('detalhesModal').addEventListener('click', function(e) {
            if (e.target === this) {
                fecharDetalhes();
            }
        });
    </script>
</body>
</html>