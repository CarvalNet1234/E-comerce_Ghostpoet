<?php
session_start();
require_once 'config/database.php';

$idioma = isset($_SESSION['idioma']) ? $_SESSION['idioma'] : 'pt';

// Textos
$textos = [
    'pt' => [
        'titulo' => 'Debug do Sistema de Carrinho',
        'usuario_logado' => 'Usuário Logado',
        'usuario_nao_logado' => 'Usuário NÃO Logado',
        'livros_disponiveis' => 'Livros Disponíveis',
        'total_livros' => 'Total de livros',
        'ids_validos' => 'IDs Válidos',
        'testar_id' => 'Testar ID',
        'voltar' => 'Voltar ao Book Details',
        'fazer_login' => 'Fazer Login'
    ],
    'en' => [
        'titulo' => 'Shopping Cart System Debug',
        'usuario_logado' => 'User Logged In',
        'usuario_nao_logado' => 'User NOT Logged In',
        'livros_disponiveis' => 'Available Books',
        'total_livros' => 'Total books',
        'ids_validos' => 'Valid IDs',
        'testar_id' => 'Test ID',
        'voltar' => 'Back to Book Details',
        'fazer_login' => 'Login'
    ]
];

$t = $textos[$idioma];

// Obter conexão e todos os livros
$pdo = getDB();
$stmt = $pdo->prepare("SELECT id, titulo_pt, titulo_en FROM livros ORDER BY id");
$stmt->execute();
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ids_validos = array_column($livros, 'id');
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['titulo']; ?></title>
    <link rel="stylesheet" href="assets/css/compiled.css">
    <link rel="icon" type="image/x-icon" href="logotipo/logotipo.ico">
</head>
<body class="bg-secondary-dark text-text-light min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold text-center mb-8 text-accent-orange">
                <?php echo $t['titulo']; ?>
            </h1>
            
            <!-- Status do Usuário -->
            <div class="bg-gray-800 rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">
                    <?php echo isset($_SESSION['usuario_id']) ? $t['usuario_logado'] : $t['usuario_nao_logado']; ?>
                </h2>
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <div class="text-green-400">
                        <p><strong>ID:</strong> <?php echo $_SESSION['usuario_id']; ?></p>
                        <p><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['usuario_email']); ?></p>
                    </div>
                <?php else: ?>
                    <div class="text-red-400">
                        <p>Você precisa fazer login para usar o carrinho.</p>
                        <a href="login.php" class="inline-block mt-4 bg-accent-orange text-white px-4 py-2 rounded-lg hover:bg-light-orange transition-colors">
                            <?php echo $t['fazer_login']; ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Livros Disponíveis -->
            <div class="bg-gray-800 rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">
                    <?php echo $t['livros_disponiveis']; ?>
                </h2>
                
                <p class="mb-4">
                    <strong><?php echo $t['total_livros']; ?>:</strong> <?php echo count($livros); ?>
                </p>
                
                <p class="mb-4">
                    <strong><?php echo $t['ids_validos']; ?>:</strong> <?php echo implode(', ', $ids_validos); ?>
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($livros as $livro): ?>
                    <div class="bg-gray-700 rounded-lg p-4">
                        <h3 class="font-semibold text-accent-orange">
                            ID: <?php echo $livro['id']; ?>
                        </h3>
                        <p class="text-sm text-gray-300">
                            <?php echo $idioma === 'pt' ? $livro['titulo_pt'] : $livro['titulo_en']; ?>
                        </p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Teste de ID -->
            <?php if (isset($_SESSION['usuario_id'])): ?>
            <div class="bg-gray-800 rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">
                    <?php echo $t['testar_id']; ?>
                </h2>
                
                <div class="space-y-4">
                    <p class="text-gray-300">
                        Teste adicionar um livro ao carrinho com IDs válidos:
                    </p>
                    
                    <?php foreach ($livros as $livro): ?>
                    <div class="flex items-center justify-between bg-gray-700 rounded-lg p-3">
                        <span>
                            ID <?php echo $livro['id']; ?> - <?php echo $idioma === 'pt' ? $livro['titulo_pt'] : $livro['titulo_en']; ?>
                        </span>
                        <button onclick="testAddToCart(<?php echo $livro['id']; ?>)" 
                                class="bg-accent-orange text-white px-3 py-1 rounded hover:bg-light-orange transition-colors">
                            Testar
                        </button>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="mt-4 p-4 bg-yellow-900 rounded-lg">
                        <p class="text-yellow-200">
                            <strong>Teste com ID inválido:</strong>
                        </p>
                        <button onclick="testAddToCart(40)" 
                                class="mt-2 bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition-colors">
                            Testar ID 40 (inválido)
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Links de Navegação -->
            <div class="text-center">
                <a href="book-details.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors mr-4">
                    <?php echo $t['voltar']; ?>
                </a>
                
                <?php if (!isset($_SESSION['usuario_id'])): ?>
                <a href="login.php" class="inline-block bg-accent-orange text-white px-6 py-3 rounded-lg hover:bg-light-orange transition-colors">
                    <?php echo $t['fazer_login']; ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function testAddToCart(livroId) {
            const url = `add_to_cart.php?livro_id=${livroId}&quantidade=1&preco=10.00`;
            
            fetch(url, {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`✅ Sucesso! Livro ID ${livroId} adicionado ao carrinho. Total: ${data.cart_count}`);
                } else {
                    alert(`❌ Erro: ${data.message}`);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(`❌ Erro de conexão: ${error.message}`);
            });
        }
    </script>
</body>
</html>