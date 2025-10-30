<?php
// Funções para sistema de usuários e carrinho

// Função para obter conexão PDO
function getPDO() {
    static $pdo = null;
    if ($pdo === null) {
        require_once __DIR__ . '/config/database.php';
        $pdo = getDB();
    }
    return $pdo;
}

function verificarLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit();
    }
}

function adicionarAoCarrinho($usuario_id, $livro_id, $quantidade = 1, $preco = 10.00) {
    $pdo = getPDO();
    
    try {
        // Verificar se o item já existe no carrinho
        $stmt = $pdo->prepare("SELECT id, quantidade FROM carrinho WHERE usuario_id = ? AND livro_id = ?");
        $stmt->execute([$usuario_id, $livro_id]);
        $item = $stmt->fetch();
        
        if ($item) {
            // Atualizar quantidade existente
            $nova_quantidade = $item['quantidade'] + $quantidade;
            $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = ? WHERE id = ?");
            $stmt->execute([$nova_quantidade, $item['id']]);
        } else {
            // Adicionar novo item
            $stmt = $pdo->prepare("INSERT INTO carrinho (usuario_id, livro_id, quantidade, preco) VALUES (?, ?, ?, ?)");
            $stmt->execute([$usuario_id, $livro_id, $quantidade, $preco]);
        }
        
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function obterCarrinho($usuario_id) {
    $pdo = getPDO();
    
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, l.titulo_pt, l.titulo_en, l.isbn, l.capa_pt, l.capa_en
            FROM carrinho c 
            JOIN livros l ON c.livro_id = l.id 
            WHERE c.usuario_id = ?
            ORDER BY c.data_adicionado DESC
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function calcularTotalCarrinho($usuario_id) {
    $pdo = getPDO();
    
    try {
        $stmt = $pdo->prepare("SELECT SUM(quantidade * preco) as total FROM carrinho WHERE usuario_id = ?");
        $stmt->execute([$usuario_id]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    } catch (PDOException $e) {
        return 0;
    }
}

function atualizarQuantidadeCarrinho($carrinho_id, $quantidade) {
    $pdo = getPDO();
    
    try {
        if ($quantidade <= 0) {
            // Remover item se quantidade for 0 ou negativa
            $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id = ?");
            $stmt->execute([$carrinho_id]);
        } else {
            // Atualizar quantidade
            $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = ? WHERE id = ?");
            $stmt->execute([$quantidade, $carrinho_id]);
        }
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function removerDoCarrinho($carrinho_id) {
    $pdo = getPDO();
    
    try {
        $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id = ?");
        $stmt->execute([$carrinho_id]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function limparCarrinho($usuario_id) {
    $pdo = getPDO();
    
    try {
        $stmt = $pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ?");
        $stmt->execute([$usuario_id]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function obterContadorCarrinho($usuario_id) {
    $pdo = getPDO();
    
    try {
        $stmt = $pdo->prepare("SELECT SUM(quantidade) as total FROM carrinho WHERE usuario_id = ?");
        $stmt->execute([$usuario_id]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    } catch (PDOException $e) {
        return 0;
    }
}
?>
