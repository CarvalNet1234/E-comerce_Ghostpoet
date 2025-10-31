<?php
/**
 * Checkout com PayPal REST API
 */

session_start();

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php?return=paypal_rest_checkout.php');
    exit();
}

// Validar usuario_id
$usuario_id = $_SESSION['usuario_id'];
if (!is_numeric($usuario_id) || strpos((string)$usuario_id, 'temp_') === 0) {
    session_destroy();
    header('Location: login.php?return=paypal_rest_checkout.php');
    exit();
}
$usuario_id = (int)$usuario_id;

require_once 'config/database.php';
require_once 'user_functions.php';
require_once 'paypal_rest_api.php';
require_once 'paypal_config.php';

$idioma = $_SESSION['idioma'] ?? 'pt';

// Obter carrinho
$carrinho = obterCarrinho($usuario_id);
if (empty($carrinho)) {
    header('Location: carrinho.php');
    exit();
}

// Calcular total com preço fixo (€5 por livro)
$total = 0;
foreach ($carrinho as $item) {
    $total += 5.00 * (int)$item['quantidade'];
}

// Criar pedido no banco de dados
try {
    error_log("=== PAYPAL REST CHECKOUT START ===");
    error_log("Usuario ID: $usuario_id");
    error_log("Total: $total");
    error_log("Carrinho items: " . count($carrinho));
    
    $pdo = getDB();
    
    // Validar usuario_id antes de criar pedido
    if (!is_numeric($usuario_id) || $usuario_id <= 0) {
        throw new Exception('ID de usuário inválido. Por favor, faça login novamente.');
    }
    
    // Inserir pedido
    error_log("Creating order in database...");
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status, data_pedido, data_atualizacao) VALUES (?, ?, 'pendente', NOW(), NOW())");
    $stmt->execute([$usuario_id, $total]);
    
    $pedido_id = $pdo->lastInsertId();
    error_log("Order created with ID: $pedido_id");
    
    // Inserir itens do pedido
    foreach ($carrinho as $item) {
        $precoFixo = 5.00;
        error_log("Adding item to order: livro_id={$item['livro_id']}, quantidade={$item['quantidade']}, preco={$precoFixo}");
        $stmt = $pdo->prepare("INSERT INTO pedido_itens (pedido_id, livro_id, quantidade, preco) VALUES (?, ?, ?, ?)");
        $stmt->execute([$pedido_id, $item['livro_id'], $item['quantidade'], $precoFixo]);
    }
    
    // Salvar ID do pedido na sessão
    $_SESSION['pedido_id'] = $pedido_id;
    error_log("Session pedido_id set to: $pedido_id");
    
} catch (Exception $e) {
    error_log("ERROR creating order: " . $e->getMessage());
    die("Erro ao criar pedido: " . $e->getMessage());
}

// Criar ordem no PayPal usando REST API
try {
    $paypal = new PayPalREST();
    
    $description = 'Compra de Livros - Ghost Poet';
    $return_url = defined('PAYPAL_RETURN_URL') ? PAYPAL_RETURN_URL : 'http://localhost/versaoFinal/paypal_rest_return.php?success=true';
    $cancel_url = defined('PAYPAL_CANCEL_URL') ? PAYPAL_CANCEL_URL : 'http://localhost/versaoFinal/carrinho.php';
    
    error_log("Creating PayPal order via REST API...");
    $result = $paypal->createOrder($total, 'EUR', $description, $return_url, $cancel_url, "ORDER_$pedido_id");
    
    if ($result['success']) {
        // Salvar order_id do PayPal na sessão
        $_SESSION['paypal_order_id'] = $result['order_id'];
        
        // Redirecionar para URL de aprovação
        if ($result['approve_url']) {
            error_log("PayPal approve URL: " . $result['approve_url']);
            error_log("=== PAYPAL REST CHECKOUT END ===");
            header('Location: ' . $result['approve_url']);
            exit();
        }
        
        error_log("ERROR: No approve URL found");
        throw new Exception('Erro ao obter URL de aprovação do PayPal');
    }
    
} catch (Exception $e) {
    error_log("PayPal REST API Error: " . $e->getMessage());
    die("Erro ao processar checkout PayPal: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment...</title>
</head>
<body>
    <div style="text-align: center; padding: 50px;">
        <h2>Processing Payment...</h2>
        <p>Please wait...</p>
    </div>
</body>
</html>

