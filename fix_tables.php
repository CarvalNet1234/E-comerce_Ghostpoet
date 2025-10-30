<?php
// Script para corrigir tabelas com problemas de foreign key
require_once 'db_connection.php';

echo "<h2>Corrigindo Tabelas com Foreign Keys</h2>";

try {
    // Primeiro, verificar se a tabela livros existe
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'livros'");
    $stmt->execute();
    $livros_exists = $stmt->fetch();
    
    echo "<h3>Verificação de Dependências:</h3>";
    if ($livros_exists) {
        echo "<p style='color: green;'>✅ Tabela 'livros' existe</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Tabela 'livros' não existe - criando tabela básica</p>";
        
        // Criar tabela livros básica
        $create_livros = "CREATE TABLE IF NOT EXISTS livros (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo_pt VARCHAR(255) NOT NULL,
            titulo_en VARCHAR(255) NOT NULL,
            isbn VARCHAR(50),
            capa_pt VARCHAR(255),
            capa_en VARCHAR(255),
            data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        $pdo->exec($create_livros);
        echo "<p style='color: green;'>✅ Tabela 'livros' criada</p>";
    }
    
    // Agora criar as tabelas sem foreign keys primeiro
    echo "<h3>Criando Tabelas Sem Foreign Keys:</h3>";
    
    // Tabela carrinho sem foreign keys
    $create_carrinho = "CREATE TABLE IF NOT EXISTS carrinho (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        livro_id INT NOT NULL,
        quantidade INT NOT NULL DEFAULT 1,
        preco DECIMAL(10,2) NOT NULL,
        data_adicionado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_usuario (usuario_id),
        INDEX idx_livro (livro_id),
        UNIQUE KEY unique_cart_item (usuario_id, livro_id)
    )";
    
    try {
        $pdo->exec($create_carrinho);
        echo "<p style='color: green;'>✅ Tabela 'carrinho' criada sem foreign keys</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erro ao criar carrinho: " . $e->getMessage() . "</p>";
    }
    
    // Tabela pedido_itens sem foreign keys
    $create_pedido_itens = "CREATE TABLE IF NOT EXISTS pedido_itens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pedido_id INT NOT NULL,
        livro_id INT NOT NULL,
        quantidade INT NOT NULL,
        preco DECIMAL(10,2) NOT NULL,
        INDEX idx_pedido (pedido_id),
        INDEX idx_livro (livro_id)
    )";
    
    try {
        $pdo->exec($create_pedido_itens);
        echo "<p style='color: green;'>✅ Tabela 'pedido_itens' criada sem foreign keys</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erro ao criar pedido_itens: " . $e->getMessage() . "</p>";
    }
    
    // Agora tentar adicionar foreign keys se possível
    echo "<h3>Adicionando Foreign Keys:</h3>";
    
    try {
        // Adicionar foreign key para carrinho -> usuarios
        $pdo->exec("ALTER TABLE carrinho ADD CONSTRAINT fk_carrinho_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE");
        echo "<p style='color: green;'>✅ Foreign key carrinho -> usuarios adicionada</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Foreign key carrinho -> usuarios já existe ou erro: " . $e->getMessage() . "</p>";
    }
    
    try {
        // Adicionar foreign key para carrinho -> livros
        $pdo->exec("ALTER TABLE carrinho ADD CONSTRAINT fk_carrinho_livro FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE CASCADE");
        echo "<p style='color: green;'>✅ Foreign key carrinho -> livros adicionada</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Foreign key carrinho -> livros já existe ou erro: " . $e->getMessage() . "</p>";
    }
    
    try {
        // Adicionar foreign key para pedido_itens -> pedidos
        $pdo->exec("ALTER TABLE pedido_itens ADD CONSTRAINT fk_pedido_itens_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE");
        echo "<p style='color: green;'>✅ Foreign key pedido_itens -> pedidos adicionada</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Foreign key pedido_itens -> pedidos já existe ou erro: " . $e->getMessage() . "</p>";
    }
    
    try {
        // Adicionar foreign key para pedido_itens -> livros
        $pdo->exec("ALTER TABLE pedido_itens ADD CONSTRAINT fk_pedido_itens_livro FOREIGN KEY (livro_id) REFERENCES livros(id)");
        echo "<p style='color: green;'>✅ Foreign key pedido_itens -> livros adicionada</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Foreign key pedido_itens -> livros já existe ou erro: " . $e->getMessage() . "</p>";
    }
    
    // Verificação final
    echo "<h3>Verificação Final:</h3>";
    $tables = ['usuarios', 'livros', 'carrinho', 'pedidos', 'pedido_itens'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if ($stmt->fetch()) {
            echo "<p style='color: green;'>✅ Tabela '$table' existe</p>";
        } else {
            echo "<p style='color: red;'>❌ Tabela '$table' não existe</p>";
        }
    }
    
    echo "<hr>";
    echo "<p><a href='test_connection.php'>Testar Conexão Novamente</a> | <a href='login.php'>Ir para Login</a> | <a href='index.php'>Ir para Home</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erro geral: " . $e->getMessage() . "</p>";
}
?>

