<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';

header('Content-Type: application/json');

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit();
}

$idioma = $_SESSION['idioma'] ?? 'pt';
$pedido_id = (int)($_GET['pedido_id'] ?? 0);

if (!$pedido_id) {
    echo json_encode(['success' => false, 'message' => 'ID do pedido inválido']);
    exit();
}

try {
    $pdo = getPDO();
    
    // Verificar se o pedido pertence ao usuário
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$pedido_id, $_SESSION['usuario_id']]);
    $pedido = $stmt->fetch();
    
    if (!$pedido) {
        echo json_encode(['success' => false, 'message' => 'Pedido não encontrado']);
        exit();
    }
    
    // Obter itens do pedido
    $stmt = $pdo->prepare("
        SELECT pi.*, l.titulo_pt, l.titulo_en, l.isbn, l.capa_pt, l.capa_en
        FROM pedido_itens pi 
        JOIN livros l ON pi.livro_id = l.id 
        WHERE pi.pedido_id = ?
        ORDER BY pi.id
    ");
    $stmt->execute([$pedido_id]);
    $itens = $stmt->fetchAll();
    
    // Gerar HTML dos detalhes
    $html = '<div class="space-y-4">';
    
    // Informações do pedido
    $html .= '<div class="border-b border-gray-600 pb-4">';
    $html .= '<h4 class="font-semibold text-accent-orange mb-2">Informações do Pedido</h4>';
    $html .= '<div class="grid grid-cols-2 gap-4 text-sm">';
    $html .= '<div><span class="text-text-gray">ID:</span> <span class="text-white">#' . $pedido['id'] . '</span></div>';
    $html .= '<div><span class="text-text-gray">Data:</span> <span class="text-white">' . date('d/m/Y H:i', strtotime($pedido['data_pedido'])) . '</span></div>';
    $html .= '<div><span class="text-text-gray">Status:</span> <span class="text-white">' . ucfirst($pedido['status']) . '</span></div>';
    $html .= '<div><span class="text-text-gray">Total:</span> <span class="text-green-400 font-semibold">€' . number_format($pedido['total'], 2) . '</span></div>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Itens do pedido
    $html .= '<div>';
    $html .= '<h4 class="font-semibold text-accent-orange mb-2">Itens do Pedido</h4>';
    $html .= '<div class="space-y-3">';
    
    foreach ($itens as $item) {
        $titulo = ($idioma === 'pt') ? $item['titulo_pt'] : $item['titulo_en'];
        $capa = ($idioma === 'en' && !empty($item['capa_en'])) ? $item['capa_en'] : $item['capa_pt'];
        
        $html .= '<div class="flex items-center space-x-4 p-3 bg-gray-700 rounded-lg">';
        $html .= '<div class="w-12 h-16 bg-gray-600 rounded flex items-center justify-center">';
        $html .= '<i class="fas fa-book text-gray-400"></i>';
        $html .= '</div>';
        $html .= '<div class="flex-1">';
        $html .= '<h5 class="font-semibold text-white">' . htmlspecialchars($titulo) . '</h5>';
        $html .= '<p class="text-text-gray text-sm">ISBN: ' . htmlspecialchars($item['isbn']) . '</p>';
        $html .= '</div>';
        $html .= '<div class="text-right">';
        $html .= '<p class="text-white">' . $item['quantidade'] . 'x</p>';
        $html .= '<p class="text-accent-orange font-semibold">€' . number_format($item['preco'], 2) . '</p>';
        $html .= '<p class="text-text-gray text-sm">Subtotal: €' . number_format($item['quantidade'] * $item['preco'], 2) . '</p>';
        $html .= '</div>';
        $html .= '</div>';
    }
    
    $html .= '</div>';
    $html .= '</div>';
    
    // Resumo
    $html .= '<div class="border-t border-gray-600 pt-4">';
    $html .= '<div class="flex justify-between items-center">';
    $html .= '<span class="text-lg font-semibold text-white">Total do Pedido:</span>';
    $html .= '<span class="text-xl font-bold text-green-400">€' . number_format($pedido['total'], 2) . '</span>';
    $html .= '</div>';
    $html .= '</div>';
    
    $html .= '</div>';
    
    echo json_encode(['success' => true, 'html' => $html]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao carregar detalhes do pedido']);
}
?>

