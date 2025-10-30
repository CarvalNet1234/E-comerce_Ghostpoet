<?php
session_start();
include 'db_connection.php'; // Conexão com o banco de dados

// Configurar a conexão para usar UTF-8
$pdo->exec("SET NAMES 'utf8'");
$pdo->exec("SET CHARACTER SET 'utf8'");
$pdo->exec("SET character_set_results = 'utf8'");

// Inicializa a mensagem
$message = '';

// Verifica se o código de confirmação foi passado na URL
if (isset($_GET['codigo']) && !empty($_GET['codigo'])) {
    $codigo_confirmacao = $_GET['codigo'];

    // Consulta para ativar a conta
    $stmt = $pdo->prepare("UPDATE usuarios SET codigo_confirmacao = NULL WHERE codigo_confirmacao = ?");
    try {
        // Execute a consulta com o código de confirmação fornecido
        $stmt->execute([$codigo_confirmacao]);
        
        // Verifica se alguma linha foi atualizada
        if ($stmt->rowCount() > 0) {
            // Conta ativada com sucesso
            header("Location: login.php");
            exit(); // É importante chamar exit() após um redirecionamento
        } else {
            $message = 'Código de confirmação inválido ou já utilizado.';
        }
    } catch (PDOException $e) {
        $message = 'Erro ao ativar a conta: ' . $e->getMessage();
    }
} else {
    $message = 'Código de confirmação não fornecido.';
}

// Exibir a mensagem se houver um erro
if (!empty($message)) {
    echo '<p>' . htmlspecialchars($message) . '</p>'; // Exibe a mensagem de forma segura
}
?>
