<?php
// Configuração do PayPal
// Modo de operação: 'live' para produção
define('PAYPAL_MODE', 'live');

// Credenciais do PayPal (LIVE)
define('PAYPAL_CLIENT_ID', 'AQYLkZVNGcsHYXvud793sdt6MD18obdvjBIza6kGu7SQ3WMpqiJoILN38SSbiBgPN1JNmu3_Ubuu-UAu');
define('PAYPAL_CLIENT_SECRET', 'EIu8_90cMvhdk5lmLzB5vV_CLnmNVMiyLxrSuRJ94jqvLIOWFU4IBLPgKMHeaFT_Md_WnQAhcJeFP0NH');
// Email do recebedor
define('PAYPAL_PAYEE_EMAIL', 'ghostpoet354@gmail.com');

// URLs de retorno (produção)
define('PAYPAL_RETURN_URL', 'https://ghostpoet.pt/versaoFinal/paypal_rest_return.php?success=true');
define('PAYPAL_CANCEL_URL', 'https://ghostpoet.pt/versaoFinal/carrinho.php');

// Configuração do banco de dados
require_once 'config/database.php';

// Função para obter configuração do PayPal
function getPayPalConfig() {
    return [
        'mode' => PAYPAL_MODE,
        'client_id' => PAYPAL_CLIENT_ID,
        'client_secret' => PAYPAL_CLIENT_SECRET,
        'return_url' => PAYPAL_RETURN_URL,
        'cancel_url' => PAYPAL_CANCEL_URL,
        'payee_email' => PAYPAL_PAYEE_EMAIL
    ];
}

// Função para criar pagamento PayPal simples
function createPayPalPayment($amount, $currency = 'EUR', $description = 'Compra de Livros') {
    $config = getPayPalConfig();
    
    // URL do PayPal para pagamento direto
    $paypalUrl = "https://www.sandbox.paypal.com/cgi-bin/webscr";
    
    $params = [
        'cmd' => '_xclick',
        'business' => PAYPAL_PAYEE_EMAIL, // Email da conta PayPal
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
        
        // Validar usuario_id (deve ser inteiro válido)
        if (!is_numeric($usuario_id) || strpos((string)$usuario_id, 'temp_') === 0 || $usuario_id <= 0) {
            throw new Exception('ID de usuário inválido');
        }
        $usuario_id = (int)$usuario_id;
        
        // Validar status
        $statuses = ['pendente', 'processando', 'enviado', 'entregue', 'cancelado'];
        if (!in_array($status, $statuses)) {
            $status = 'pendente';
        }
        
        // Inserir pedido
        $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, status, data_pedido) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$usuario_id, $total, $status]);
        
        $pedido_id = $pdo->lastInsertId();
        
        // Inserir itens do pedido com preço fixo (€5 por livro)
        $carrinho = obterCarrinho($usuario_id);
        foreach ($carrinho as $item) {
            $precoFixo = 5.00;
            $stmt = $pdo->prepare("INSERT INTO pedido_itens (pedido_id, livro_id, quantidade, preco) VALUES (?, ?, ?, ?)");
            $stmt->execute([$pedido_id, $item['livro_id'], $item['quantidade'], $precoFixo]);
        }
        
        return $pedido_id;
        
    } catch (Exception $e) {
        error_log("Erro ao salvar pedido: " . $e->getMessage());
        return false;
    }
}
?>
