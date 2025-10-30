<?php
// Script para criar tabelas que estão faltando
require_once 'db_connection.php';

echo "<h2>Criando Tabelas Faltantes</h2>";

try {
    // SQL para criar tabelas faltantes
    $sql_queries = [
        // Tabela carrinho
        "CREATE TABLE IF NOT EXISTS carrinho (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            livro_id INT NOT NULL,
            quantidade INT NOT NULL DEFAULT 1,
            preco DECIMAL(10,2) NOT NULL,
            data_adicionado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
            FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE CASCADE,
            UNIQUE KEY unique_cart_item (usuario_id, livro_id)
        )",
        
        // Tabela pedidos
        "CREATE TABLE IF NOT EXISTS pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            status ENUM('pendente', 'pago', 'enviado', 'entregue', 'cancelado') DEFAULT 'pendente',
            metodo_pagamento VARCHAR(50),
            data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        )",
        
        // Tabela pedido_itens
        "CREATE TABLE IF NOT EXISTS pedido_itens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pedido_id INT NOT NULL,
            livro_id INT NOT NULL,
            quantidade INT NOT NULL,
            preco DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
            FOREIGN KEY (livro_id) REFERENCES livros(id)
        )"
    ];
    
    // Executar cada query
    foreach ($sql_queries as $index => $sql) {
        try {
            $pdo->exec($sql);
            $table_names = ['carrinho', 'pedidos', 'pedido_itens'];
            echo "<p style='color: green;'>✅ Tabela '{$table_names[$index]}' criada com sucesso!</p>";
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Erro ao criar tabela: " . $e->getMessage() . "</p>";
        }
    }
    
    // Verificar se todas as tabelas foram criadas
    echo "<h3>Verificação Final:</h3>";
    $tables = ['usuarios', 'carrinho', 'pedidos', 'pedido_itens'];
    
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

