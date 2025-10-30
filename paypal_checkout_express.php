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

// Obter dados do carrinho
$carrinho = obterCarrinho($_SESSION['usuario_id']);
$total = calcularTotalCarrinho($_SESSION['usuario_id']);

if (count($carrinho) === 0) {
    header('Location: carrinho.php');
    exit();
}

// Textos
$textos = [
    'pt' => [
        'titulo' => 'Finalizar Compra',
        'processando' => 'Processando pagamento...',
        'redirecionando' => 'Redirecionando para PayPal...',
        'erro' => 'Erro ao processar pagamento',
        'resumo_pedido' => 'Resumo do Pedido',
        'total' => 'Total',
        'pagar_paypal' => 'Pagar com PayPal',
        'voltar_carrinho' => 'Voltar ao Carrinho'
    ],
    'en' => [
        'titulo' => 'Checkout',
        'processando' => 'Processing payment...',
        'redirecionando' => 'Redirecting to PayPal...',
        'erro' => 'Error processing payment',
        'resumo_pedido' => 'Order Summary',
        'total' => 'Total',
        'pagar_paypal' => 'Pay with PayPal',
        'voltar_carrinho' => 'Back to Cart'
    ]
];

$t = $textos[$idioma];

// Criar pedido no banco
try {
    $pdo = getDB();
    
    // Inserir pedido
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status, data_pedido) VALUES (?, ?, 'pendente', NOW())");
    $stmt->execute([$_SESSION['usuario_id'], $total]);
    
    $pedido_id = $pdo->lastInsertId();
    
    // Inserir itens do pedido
    foreach ($carrinho as $item) {
        $stmt = $pdo->prepare("INSERT INTO pedido_itens (pedido_id, livro_id, quantidade, preco) VALUES (?, ?, ?, ?)");
        $stmt->execute([$pedido_id, $item['livro_id'], $item['quantidade'], $item['preco']]);
    }
    
    // Salvar ID do pedido na sessão
    $_SESSION['pedido_id'] = $pedido_id;
    
} catch (Exception $e) {
    die("Erro ao criar pedido: " . $e->getMessage());
}

// Método PayPal Express Checkout (mais confiável)
$paypal_url = "https://www.sandbox.paypal.com/cgi-bin/webscr";
$params = [
    'cmd' => '_express-checkout',
    'useraction' => 'commit',
    'token' => 'EC-' . $pedido_id . '-' . time(), // Token único
    'payerid' => 'P' . $pedido_id, // Payer ID
    'paymentaction' => 'sale',
    'currencycode' => 'EUR',
    'amt' => $total,
    'itemamt' => $total,
    'shippingamt' => '0.00',
    'taxamt' => '0.00',
    'desc' => 'Compra de Livros - Ghost Poet',
    'returnurl' => 'http://localhost/versaoFinal/paypal_return_fixed.php?success=true',
    'cancelurl' => 'http://localhost/versaoFinal/carrinho.php',
    'notifyurl' => 'http://localhost/versaoFinal/paypal_notify_fixed.php',
    'custom' => $pedido_id,
    'noshipping' => '1',
    'allownote' => '0',
    'localecode' => ($idioma === 'pt') ? 'pt_PT' : 'en_US'
];

$paypal_redirect_url = $paypal_url . '?' . http_build_query($params);
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['titulo']; ?> - Ghost Poet</title>
    <link rel="icon" href="logotipo/logotipo.ico" type="image/x-icon">
    <link rel="shortcut icon" href="logotipo/logotipo.ico" type="image/x-icon">
    <link href="assets/css/compiled.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .checkout-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #f97316;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 2rem;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .paypal-button {
            background: #0070ba;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 1rem;
            font-weight: 600;
        }
        .paypal-button:hover {
            background: #005ea6;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 112, 186, 0.3);
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        .order-total {
            font-weight: bold;
            font-size: 1.2rem;
            color: #f97316;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid #f97316;
        }
        .countdown {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            color: #1976d2;
        }
        .error-message {
            background: #ffebee;
            border: 1px solid #f44336;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            color: #c62828;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="loading-spinner"></div>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            <?php echo $t['processando']; ?>
        </h1>
        
        <p class="text-gray-600 mb-6">
            <?php echo $t['redirecionando']; ?>
        </p>
        
        <!-- Resumo do Pedido -->
        <div class="order-summary">
            <h3 class="text-xl font-bold mb-4"><?php echo $t['resumo_pedido']; ?></h3>
            
            <?php foreach ($carrinho as $item): ?>
                <div class="order-item">
                    <span><?php echo htmlspecialchars($item['titulo_pt']); ?></span>
                    <span>€<?php echo number_format($item['preco'], 2); ?> x <?php echo $item['quantidade']; ?></span>
                </div>
            <?php endforeach; ?>
            
            <div class="order-total">
                <?php echo $t['total']; ?>: €<?php echo number_format($total, 2); ?>
            </div>
        </div>
        
        <!-- Contagem regressiva -->
        <div class="countdown">
            <i class="fas fa-clock mr-2"></i>
            <span id="countdown-text"><?php echo ($idioma === 'pt') ? 'Redirecionando em' : 'Redirecting in'; ?> <span id="countdown">5</span> <?php echo ($idioma === 'pt') ? 'segundos...' : 'seconds...'; ?></span>
        </div>
        
        <!-- Botão PayPal -->
        <a href="<?php echo $paypal_redirect_url; ?>" class="paypal-button" id="paypal-btn">
            <i class="fab fa-paypal mr-2"></i>
            <?php echo $t['pagar_paypal']; ?>
        </a>
        
        <div class="mt-4">
            <a href="carrinho.php" class="text-gray-500 hover:text-gray-700">
                <?php echo $t['voltar_carrinho']; ?>
            </a>
        </div>
        
        <!-- Debug info -->
        <div class="mt-6 p-4 bg-gray-100 rounded-lg text-left text-sm">
            <h4 class="font-bold mb-2">Debug Info:</h4>
            <p><strong>Pedido ID:</strong> <?php echo $pedido_id; ?></p>
            <p><strong>Total:</strong> €<?php echo number_format($total, 2); ?></p>
            <p><strong>URL PayPal:</strong> <a href="<?php echo $paypal_redirect_url; ?>" target="_blank" class="text-blue-600">Testar Link</a></p>
        </div>
    </div>
    
    <script>
        // Auto-redirecionar após 5 segundos
        let countdown = 5;
        const countdownElement = document.getElementById('countdown');
        const countdownText = document.getElementById('countdown-text');
        const paypalBtn = document.getElementById('paypal-btn');
        
        const countdownInterval = setInterval(function() {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                countdownText.innerHTML = '<?php echo ($idioma === 'pt') ? 'Redirecionando agora...' : 'Redirecting now...'; ?>';
                setTimeout(function() {
                    window.location.href = '<?php echo $paypal_redirect_url; ?>';
                }, 500);
            }
        }, 1000);
        
        // Permitir clique manual no botão
        paypalBtn.addEventListener('click', function(e) {
            clearInterval(countdownInterval);
            countdownText.innerHTML = '<?php echo ($idioma === 'pt') ? 'Redirecionando...' : 'Redirecting...'; ?>';
        });
    </script>
</body>
</html>

