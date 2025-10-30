<?php
/**
 * Arquivo de Conexão com Banco de Dados
 * Ghost Poet System
 */

// Configurações do banco de dados
$host = 'localhost';
$dbname = 'ghost_poet';
$username = 'root';
$password = '';

try {
    // Primeiro, conectar sem especificar o banco
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Verificar se o banco existe, se não, criar
    $stmt = $pdo->prepare("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?");
    $stmt->execute([$dbname]);
    
    if (!$stmt->fetch()) {
        // Criar o banco de dados
        $pdo->exec("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
    
    // Reconectar especificando o banco
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Verificar e criar tabelas se necessário
    $tables = ['usuarios', 'carrinho', 'pedidos', 'pedido_itens'];
    $missing_tables = [];
    
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if (!$stmt->fetch()) {
            $missing_tables[] = $table;
        }
    }
    
    // Se há tabelas faltando, criar todas
    if (!empty($missing_tables)) {
        // Primeiro, verificar se tabela livros existe
        $stmt = $pdo->prepare("SHOW TABLES LIKE 'livros'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            // Criar tabela livros básica
            $pdo->exec("CREATE TABLE IF NOT EXISTS livros (
                id INT AUTO_INCREMENT PRIMARY KEY,
                titulo_pt VARCHAR(255) NOT NULL,
                titulo_en VARCHAR(255) NOT NULL,
                isbn VARCHAR(50),
                capa_pt VARCHAR(255),
                capa_en VARCHAR(255),
                data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
        }
        
        $sql_queries = [
            // Tabela carrinho sem foreign keys
            "CREATE TABLE IF NOT EXISTS carrinho (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NOT NULL,
                livro_id INT NOT NULL,
                quantidade INT NOT NULL DEFAULT 1,
                preco DECIMAL(10,2) NOT NULL,
                data_adicionado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_usuario (usuario_id),
                INDEX idx_livro (livro_id),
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
                INDEX idx_usuario (usuario_id)
            )",
            
            // Tabela pedido_itens sem foreign keys
            "CREATE TABLE IF NOT EXISTS pedido_itens (
                id INT AUTO_INCREMENT PRIMARY KEY,
                pedido_id INT NOT NULL,
                livro_id INT NOT NULL,
                quantidade INT NOT NULL,
                preco DECIMAL(10,2) NOT NULL,
                INDEX idx_pedido (pedido_id),
                INDEX idx_livro (livro_id)
            )"
        ];
        
        foreach ($sql_queries as $sql) {
            try {
                $pdo->exec($sql);
            } catch (PDOException $e) {
                // Ignorar erros de tabelas que já existem
                if (strpos($e->getMessage(), 'already exists') === false) {
                    error_log("Erro ao criar tabela: " . $e->getMessage());
                }
            }
        }
    }
    
} catch (PDOException $e) {
    error_log("Erro na conexão principal: " . $e->getMessage());
    
    // Tentar conexão alternativa
    try {
        require_once 'db_connection_alternative.php';
    } catch (Exception $e2) {
        error_log("Erro na conexão alternativa: " . $e2->getMessage());
        die("Erro ao acessar o banco de dados. Verifique se o MySQL está rodando e tente novamente.");
    }
}
?>
