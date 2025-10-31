<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';
require_once 'paypal_config.php';

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit();
}

// Validar que usuario_id é um inteiro válido (não sessão temporária)
$usuario_id = $_SESSION['usuario_id'];
if (!is_numeric($usuario_id) || strpos((string)$usuario_id, 'temp_') === 0 || $usuario_id <= 0) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'ID de usuário inválido. Por favor, faça login novamente.']);
    exit();
}
$usuario_id = (int)$usuario_id;

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit();
}

// Obter dados do JSON
$raw_input = file_get_contents('php://input');
$input = json_decode($raw_input, true);

// Debug: verificar se o JSON foi decodificado corretamente
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'JSON inválido: ' . json_last_error_msg()]);
    exit();
}

if (!$input || !isset($input['total'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dados inválidos', 'debug' => $raw_input]);
    exit();
}

try {
    $total = floatval($input['total']);
    $description = $input['description'] ?? 'Compra de Livros';
    
    // Criar pedido no banco
    $pedido_id = saveOrder($usuario_id, $total, 'pending');
    
    if (!$pedido_id) {
        throw new Exception('Erro ao criar pedido');
    }
    
    // Criar URL do PayPal
    $paypal_url = createPayPalPayment($total, 'EUR', $description);
    
    // Adicionar ID do pedido à URL
    $paypal_url .= '&custom=' . $pedido_id;
    
    echo json_encode([
        'success' => true,
        'paypal_url' => $paypal_url,
        'pedido_id' => $pedido_id
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno: ' . $e->getMessage()
    ]);
}
?>
