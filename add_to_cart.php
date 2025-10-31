<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'cart_count' => 0];

// Debug: Log inicial
error_log("DEBUG add_to_cart.php - REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD']);
error_log("DEBUG add_to_cart.php - GET: " . print_r($_GET, true));
error_log("DEBUG add_to_cart.php - SESSION usuario_id: " . (isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 'NÃO DEFINIDO'));

try {
    // Obter conexão com a base de dados
    $pdo = getDB();
    
    // Verificar se usuário está logado
    if (!isset($_SESSION['usuario_id'])) {
        $response['message'] = 'É necessário fazer login para adicionar itens ao carrinho';
        $response['requires_login'] = true;
        echo json_encode($response);
        exit();
    }

    // Aceitar tanto GET quanto POST
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Dados via GET (parâmetros da URL)
        $livro_id = isset($_GET['livro_id']) ? (int)$_GET['livro_id'] : null;
        $quantidade = isset($_GET['quantidade']) ? (int)$_GET['quantidade'] : null;
        $preco = isset($_GET['preco']) ? (float)$_GET['preco'] : null;
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Dados via POST (JSON)
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || !isset($input['livro_id']) || !isset($input['quantidade']) || !isset($input['preco'])) {
            $response['message'] = 'Dados inválidos';
            echo json_encode($response);
            exit();
        }
        
        $livro_id = (int)$input['livro_id'];
        $quantidade = (int)$input['quantidade'];
        $preco = (float)$input['preco'];
    } else {
        $response['message'] = 'Método não permitido';
        echo json_encode($response);
        exit();
    }

    // Verificar se todos os dados necessários estão presentes
    if (!$livro_id || !$quantidade || !$preco) {
        $response['message'] = 'Dados inválidos';
        echo json_encode($response);
        exit();
    }
    $usuario_id = $_SESSION['usuario_id'];

    // Verificar se o livro existe
    $stmt = $pdo->prepare("SELECT id FROM livros WHERE id = ?");
    $stmt->execute([$livro_id]);
    $book_exists = $stmt->fetch();
    
    // Debug: Log para identificar o problema
    error_log("DEBUG add_to_cart.php - livro_id: $livro_id, book_exists: " . ($book_exists ? 'SIM' : 'NÃO'));
    
    if (!$book_exists) {
        // Obter lista de IDs válidos para debug
        $stmt = $pdo->prepare("SELECT id FROM livros ORDER BY id");
        $stmt->execute();
        $valid_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        error_log("DEBUG add_to_cart.php - IDs válidos: " . implode(', ', $valid_ids));
        
        $response['message'] = 'Livro não encontrado (ID: ' . $livro_id . '). IDs válidos: ' . implode(', ', $valid_ids);
        echo json_encode($response);
        exit();
    }

    // Adicionar ao carrinho
    $success = adicionarAoCarrinho($usuario_id, $livro_id, $quantidade, $preco);

    if ($success) {
        // Obter contador atualizado do carrinho
        $cart_count = obterContadorCarrinho($usuario_id);
        
        $response['success'] = true;
        $response['message'] = 'Item adicionado ao carrinho com sucesso';
        $response['cart_count'] = $cart_count;
    } else {
        $response['message'] = 'Erro ao adicionar ao carrinho';
    }

} catch (Exception $e) {
    $response['message'] = 'Erro interno: ' . $e->getMessage();
    error_log("Erro em add_to_cart.php: " . $e->getMessage());
}

echo json_encode($response);
?>
