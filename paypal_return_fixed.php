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
        'titulo' => 'Pagamento Realizado',
        'sucesso' => 'Pagamento realizado com sucesso!',
        'erro' => 'Erro no pagamento',
        'pedido_processado' => 'Seu pedido foi processado e será enviado em breve.',
        'voltar_carrinho' => 'Voltar ao Carrinho',
        'ver_pedidos' => 'Ver Meus Pedidos',
        'continuar_comprando' => 'Continuar Comprando',
        'numero_pedido' => 'Número do Pedido',
        'pagamento_cancelado' => 'Pagamento cancelado ou falhou'
    ],
    'en' => [
        'titulo' => 'Payment Completed',
        'sucesso' => 'Payment completed successfully!',
        'erro' => 'Payment Error',
        'pedido_processado' => 'Your order has been processed and will be sent soon.',
        'voltar_carrinho' => 'Back to Cart',
        'ver_pedidos' => 'View My Orders',
        'continuar_comprando' => 'Continue Shopping',
        'numero_pedido' => 'Order Number',
        'pagamento_cancelado' => 'Payment cancelled or failed'
    ]
];

$t = $textos[$idioma];

$success = false;
$message = '';
$pedido_id = $_SESSION['pedido_id'] ?? null;

// Log para debug
error_log("PayPal Return - GET: " . print_r($_GET, true));
error_log("PayPal Return - POST: " . print_r($_POST, true));
error_log("PayPal Return - pedido_id: " . $pedido_id);

// Verificar se o pagamento foi bem-sucedido (pode vir via GET ou POST)
$payment_success = isset($_GET['success']) && $_GET['success'] == 'true';
$payment_success = $payment_success || (isset($_POST['payment_status']) && $_POST['payment_status'] == 'Completed');

if ($payment_success) {
    try {
        // Capturar dados do PayPal (pode vir via GET ou POST)
        $txn_id = $_GET['tx'] ?? $_POST['txn_id'] ?? null; // Transaction ID
        $payer_id = $_GET['PayerID'] ?? $_POST['payer_id'] ?? null; // Payer ID
        
        // Atualizar status do pedido para 'pago' com códigos de confirmação
        if ($pedido_id) {
            $pdo = getDB();
            
            error_log("Updating order $pedido_id with txn_id: $txn_id, payer_id: $payer_id");
            
            // Atualizar status e salvar códigos se não foram salvos pelo webhook
            $stmt = $pdo->prepare("UPDATE pedidos SET status = 'processando', paypal_transaction_id = COALESCE(?, paypal_transaction_id), paypal_payer_id = COALESCE(?, paypal_payer_id) WHERE id = ?");
            $stmt->execute([$txn_id, $payer_id, $pedido_id]);
            
            error_log("Order updated successfully");
            
            // Limpar carrinho após pagamento bem-sucedido
            limparCarrinho($_SESSION['usuario_id']);
            
            $success = true;
            $message = $t['sucesso'];
        } else {
            $message = 'Erro: ID do pedido não encontrado';
            error_log("ERROR: No pedido_id found in session");
        }
    } catch (Exception $e) {
        $message = 'Erro ao processar pagamento: ' . $e->getMessage();
        error_log("EXCEPTION: " . $e->getMessage());
    }
} else {
    $message = $t['pagamento_cancelado'];
}

// NÃO limpar sessão do pedido ainda para debug
// unset($_SESSION['pedido_id']);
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
        .result-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .success-icon {
            font-size: 4rem;
            color: #10b981;
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }
        .error-icon {
            font-size: 4rem;
            color: #ef4444;
            margin-bottom: 1rem;
            animation: shake 0.5s ease-in-out;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .orange-button {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            margin: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }
        .orange-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
        }
        .gray-button {
            background: #6b7280;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            margin: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .gray-button:hover {
            background: #4b5563;
            transform: translateY(-2px);
        }
        .order-info {
            background: #f0f9ff;
            border: 1px solid #0ea5e9;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            color: #0c4a6e;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <?php if ($success): ?>
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                <?php echo $t['sucesso']; ?>
            </h1>
            <p class="text-gray-600 mb-8">
                <?php echo $t['pedido_processado']; ?>
            </p>
            
            <?php if ($pedido_id): ?>
                <div class="order-info">
                    <p class="text-lg font-semibold">
                        <i class="fas fa-receipt mr-2"></i>
                        <strong><?php echo $t['numero_pedido']; ?>:</strong> #<?php echo $pedido_id; ?>
                    </p>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                <?php echo $t['erro']; ?>
            </h1>
            <p class="text-gray-600 mb-8">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <?php if ($success): ?>
                <a href="index.php" class="gray-button">
                    <i class="fas fa-book mr-2"></i>
                    <?php echo $t['continuar_comprando']; ?>
                </a>
            <?php else: ?>
                <a href="carrinho.php" class="orange-button">
                    <i class="fas fa-shopping-cart mr-2"></i>
                    <?php echo $t['voltar_carrinho']; ?>
                </a>
                <a href="index.php" class="gray-button">
                    <i class="fas fa-book mr-2"></i>
                    <?php echo $t['continuar_comprando']; ?>
                </a>
            <?php endif; ?>
        </div>
        
        
    </div>
</body>
</html>

