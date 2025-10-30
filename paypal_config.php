<?php
// Configuração do PayPal
// Modo sandbox para testes (mude para 'live' em produção)
define('PAYPAL_MODE', 'sandbox');

// Credenciais do PayPal (atualizadas)
define('PAYPAL_CLIENT_ID', 'ASGNCxjoJpRK2XAop8dlcgzftUYM3D5FXQkj-PCR_VQuv9N-3ALdmadenIQkZJ1ibSjTBHaGYhHp_jF7');
define('PAYPAL_CLIENT_SECRET', 'EIvILjfPthizbnoicrvduLqEX92-huP_szM6QYFL5piQGx9QDwsG0_P4gh0YXRUQOSOjmns-X4ws9V9W');

// URLs de retorno
define('PAYPAL_RETURN_URL', 'http://localhost/versaoFinal/paypal_success.php');
define('PAYPAL_CANCEL_URL', 'http://localhost/versaoFinal/carrinho.php');

// Configuração do banco de dados
require_once 'config/database.php';

// Função para obter configuração do PayPal
function getPayPalConfig() {
    return [
        'mode' => PAYPAL_MODE,
        'client_id' => PAYPAL_CLIENT_ID,
        'client_secret' => PAYPAL_CLIENT_SECRET,
        'return_url' => PAYPAL_RETURN_URL,
        'cancel_url' => PAYPAL_CANCEL_URL
    ];
}

// Função para criar pagamento PayPal simples
function createPayPalPayment($amount, $currency = 'EUR', $description = 'Compra de Livros') {
    $config = getPayPalConfig();
    
    // URL do PayPal para pagamento direto
    $paypalUrl = "https://www.sandbox.paypal.com/cgi-bin/webscr";
    
    $params = [
        'cmd' => '_xclick',
        'business' => 'your-email@example.com', // Email da conta PayPal
        'item_name' => $description,
        'amount' => $amount,
        'currency_code' => $currency,
        'return' => $config['return_url'],
        'cancel_return' => $config['cancel_url'],
        'notify_url' => 'http://localhost/versaoFinal/paypal_notify.php'
    ];
    
    return $paypalUrl . '?' . http_build_query($params);
}

// Função para salvar pedido no banco
function saveOrder($usuario_id, $total, $status = 'pendente') {
    try {
        $pdo = getDB();
        
        // Validar status
        $statuses = ['pendente', 'processando', 'enviado', 'entregue', 'cancelado'];
        if (!in_array($status, $statuses)) {
            $status = 'pendente';
        }
        
        // Inserir pedido
        $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status, data_pedido) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$usuario_id, $total, $status]);
        
        $pedido_id = $pdo->lastInsertId();
        
        // Inserir itens do pedido
        $carrinho = obterCarrinho($usuario_id);
        foreach ($carrinho as $item) {
            $stmt = $pdo->prepare("INSERT INTO pedido_itens (pedido_id, livro_id, quantidade, preco) VALUES (?, ?, ?, ?)");
            $stmt->execute([$pedido_id, $item['livro_id'], $item['quantidade'], $item['preco']]);
        }
        
        return $pedido_id;
        
    } catch (Exception $e) {
        error_log("Erro ao salvar pedido: " . $e->getMessage());
        return false;
    }
}
?>
