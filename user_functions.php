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

function adicionarAoCarrinho($usuario_id, $livro_id, $quantidade = 1, $preco = 5.00) {
    $pdo = getPDO();
    
    try {
        // Preço fixo por livro: €5.00
        $preco = 5.00;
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
        error_log("removerDoCarrinho: tentando remover id=" . (int)$carrinho_id);
        $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id = ?");
        $stmt->execute([$carrinho_id]);
        $rows = $stmt->rowCount();
        error_log("removerDoCarrinho: rowCount=" . $rows);
        return $rows > 0;
    } catch (PDOException $e) {
        error_log("removerDoCarrinho: erro PDO - " . $e->getMessage());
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

// Função para verificar se o usuário pagou pelo livro
function usuarioPagouLivro($usuario_id, $livro_id) {
    $pdo = getPDO();
    
    try {
        // Verificar se existe um pedido PAID que contém este livro
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total
            FROM pedidos p
            INNER JOIN pedido_itens pi ON p.id = pi.pedido_id
            WHERE p.usuario_id = ? 
            AND pi.livro_id = ?
            AND p.status IN ('processando', 'enviado', 'entregue')
        ");
        $stmt->execute([$usuario_id, $livro_id]);
        $result = $stmt->fetch();
        
        $paid = ($result['total'] > 0);
        error_log("usuarioPagouLivro: usuario_id=$usuario_id, livro_id=$livro_id, paid=$paid");
        
        return $paid;
    } catch (PDOException $e) {
        error_log("Erro ao verificar pagamento: " . $e->getMessage());
        return false;
    }
}

// Função para obter livros comprados pelo usuário
function obterLivrosComprados($usuario_id) {
    $pdo = getPDO();
    
    try {
        $stmt = $pdo->prepare("
            SELECT DISTINCT l.*
            FROM livros l
            INNER JOIN pedido_itens pi ON l.id = pi.livro_id
            INNER JOIN pedidos p ON pi.pedido_id = p.id
            WHERE p.usuario_id = ?
            AND p.status IN ('processando', 'enviado', 'entregue')
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}
?>
