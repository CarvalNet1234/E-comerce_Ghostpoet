<?php
/**
 * Retorno do PayPal após pagamento (REST API)
 */

session_start();

require_once 'config/database.php';
require_once 'user_functions.php';
require_once 'paypal_rest_api.php';

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

$idioma = $_SESSION['idioma'] ?? 'pt';
$pedido_id = $_SESSION['pedido_id'] ?? null;
$paypal_order_id = $_SESSION['paypal_order_id'] ?? null;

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
        'pagamento_cancelado' => 'Pagamento cancelado ou falhou',
        'processing' => 'Processando pagamento...'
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
        'pagamento_cancelado' => 'Payment cancelled or failed',
        'processing' => 'Processing payment...'
    ]
];

$t = $textos[$idioma];

$success = false;
$message = '';
$transaction_id = null;
$payer_id = null;

error_log("PayPal REST Return - GET: " . print_r($_GET, true));
error_log("PayPal REST Return - pedido_id: " . $pedido_id);
error_log("PayPal REST Return - paypal_order_id: " . $paypal_order_id);

// Verificar se o pagamento foi bem-sucedido
$payment_success = isset($_GET['success']) && $_GET['success'] == 'true';
$token = $_GET['token'] ?? null;

if ($payment_success && $token && $paypal_order_id && $pedido_id) {
    try {
        error_log("Capturing payment for order: $paypal_order_id");
        
        // Capturar pagamento
        $paypal = new PayPalREST();
        $result = $paypal->captureOrder($paypal_order_id);
        
        if ($result['success']) {
            $transaction_id = $result['transaction_id'];
            $payer_id = $result['payer_id'];
            
            error_log("Payment captured successfully - tx_id: $transaction_id, payer_id: $payer_id");
            
            // Atualizar pedido no banco
            $pdo = getDB();
            $stmt = $pdo->prepare("UPDATE pedidos SET status = 'processando', paypal_transaction_id = ?, paypal_payer_id = ? WHERE id = ?");
            $stmt->execute([$transaction_id, $payer_id, $pedido_id]);
            
            error_log("Order $pedido_id updated successfully");
            
            // Limpar carrinho
            limparCarrinho($_SESSION['usuario_id']);
            
            $success = true;
            $message = $t['sucesso'];
        } else {
            $message = 'Erro ao capturar pagamento';
        }
        
    } catch (Exception $e) {
        error_log("PayPal Capture Error: " . $e->getMessage());
        $message = 'Erro ao processar pagamento: ' . $e->getMessage();
    }
} else {
    $message = $t['pagamento_cancelado'];
}

// Limpar sessões
unset($_SESSION['pedido_id']);
unset($_SESSION['paypal_order_id']);
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($success) ? $t['sucesso'] : $t['erro']; ?> - Ghost Poet</title>
    <link rel="icon" href="logotipo/logotipo.ico" type="image/x-icon">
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
        .container {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        .button {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            margin: 0.5rem;
            transition: all 0.3s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <div class="icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 style="color: #10b981; margin-bottom: 1rem;"><?php echo $t['sucesso']; ?></h1>
            <p style="margin-bottom: 2rem;"><?php echo $t['pedido_processado']; ?></p>
            
            
            
        <?php else: ?>
            <div class="icon error">
                <i class="fas fa-times-circle"></i>
            </div>
            <h1 style="color: #ef4444; margin-bottom: 1rem;"><?php echo $t['erro']; ?></h1>
            <p style="margin-bottom: 2rem;"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <div style="margin-top: 2rem;">
            <a href="index.php" class="button">
                <i class="fas fa-home"></i> <?php echo $t['continuar_comprando']; ?>
            </a>
            
        </div>
        
        
    </div>
</body>
</html>

