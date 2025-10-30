<?php
/**
 * Arquivo de Conexão Alternativa com Banco de Dados
 * Ghost Poet System - Versão de Fallback
 */

// Configurações do banco de dados
$host = 'localhost';
$username = 'root';
$password = '';

// Lista de bancos para tentar
$databases = ['ghost_poet', 'test', 'mysql'];

$pdo = null;
$dbname = null;

foreach ($databases as $db) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $dbname = $db;
        break;
    } catch (PDOException $e) {
        continue;
    }
}

if (!$pdo) {
    // Se nenhum banco funcionar, tentar criar o ghost_poet
    try {
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `ghost_poet` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        $pdo = new PDO("mysql:host=$host;dbname=ghost_poet;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $dbname = 'ghost_poet';
    } catch (PDOException $e) {
        error_log("Erro na conexão: " . $e->getMessage());
        die("Erro ao acessar o banco de dados. Verifique se o MySQL está rodando.");
    }
}

// Criar tabelas se necessário
try {
    $tables = ['usuarios', 'carrinho', 'pedidos', 'pedido_itens'];
    $missing_tables = [];
    
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if (!$stmt->fetch()) {
            $missing_tables[] = $table;
        }
    }
    
    if (!empty($missing_tables)) {
        // Executar script de criação das tabelas
        $sql = file_get_contents(__DIR__ . '/database_setup.sql');
        if ($sql) {
            $pdo->exec($sql);
        }
    }
} catch (Exception $e) {
    error_log("Erro ao criar tabelas: " . $e->getMessage());
}
?>

