<?php
// Arquivo de notificação do PayPal (webhook) - Versão corrigida
// Este arquivo é chamado pelo PayPal para confirmar pagamentos

require_once 'config/database.php';
require_once 'user_functions.php';

// Log da notificação
$raw_input = file_get_contents('php://input');
error_log("PayPal Notification received: " . $raw_input);

// Verificar se é uma notificação válida do PayPal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Parse dos dados do PayPal
        parse_str($raw_input, $post_data);
        
        // Log dos dados recebidos
        error_log("PayPal Data: " . print_r($post_data, true));
        
        // Verificar se o pagamento foi aprovado
        if (isset($post_data['payment_status']) && $post_data['payment_status'] === 'Completed') {
            $custom = $post_data['custom'] ?? null; // ID do pedido
            $txn_id = $post_data['txn_id'] ?? null; // Transaction ID do PayPal
            $payer_id = $post_data['payer_id'] ?? null; // Payer ID do PayPal
            
            if ($custom) {
                // Atualizar status do pedido e salvar códigos de confirmação
                $pdo = getDB();
                $stmt = $pdo->prepare("UPDATE pedidos SET status = 'processando', paypal_transaction_id = ?, paypal_payer_id = ? WHERE id = ?");
                $stmt->execute([$txn_id, $payer_id, $custom]);
                
                error_log("Order $custom updated to PAID with transaction ID: $txn_id");
                
                // Responder ao PayPal
                http_response_code(200);
                echo "OK";
            } else {
                error_log("No custom parameter found");
                http_response_code(400);
                echo "ERROR: No custom parameter";
            }
        } else {
            error_log("Payment not completed. Status: " . ($post_data['payment_status'] ?? 'unknown'));
            http_response_code(200);
            echo "OK";
        }
        
    } catch (Exception $e) {
        error_log("PayPal notification error: " . $e->getMessage());
        http_response_code(500);
        echo "ERROR: " . $e->getMessage();
    }
} else {
    error_log("Invalid request method: " . $_SERVER['REQUEST_METHOD']);
    http_response_code(405);
    echo "Method not allowed";
}
?>

