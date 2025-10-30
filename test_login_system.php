<?php
// Testar sistema de login
session_start();

echo "=== TESTE DO SISTEMA DE LOGIN ===" . PHP_EOL;
echo "" . PHP_EOL;

try {
    require_once 'config/database.php';
    require_once 'user_functions.php';
    
    // Testar conexão
    $pdo = getDB();
    echo "✅ Conexão com base de dados: OK" . PHP_EOL;
    
    // Verificar se existem usuários
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM usuarios');
    $stmt->execute();
    $total_usuarios = $stmt->fetch();
    echo "✅ Total de usuários na base: " . $total_usuarios['total'] . PHP_EOL;
    
    // Testar login com usuário existente
    $email_teste = 'teste@finalghost.com';
    $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email_teste]);
    $usuario = $stmt->fetch();
    
    if ($usuario) {
        echo "✅ Usuário teste encontrado: " . $usuario['nome'] . " (" . $usuario['email'] . ")" . PHP_EOL;
        echo "   ID: " . $usuario['id'] . PHP_EOL;
    } else {
        echo "⚠️  Usuário teste não encontrado. Criando usuário de teste..." . PHP_EOL;
        
        // Criar usuário de teste
        $senha_hash = password_hash('123456', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, tipo) VALUES (?, ?, ?, ?)');
        $stmt->execute(['Usuário Teste', $email_teste, $senha_hash, 'normal']);
        
        echo "✅ Usuário teste criado com sucesso!" . PHP_EOL;
        echo "   Email: " . $email_teste . PHP_EOL;
        echo "   Senha: 123456" . PHP_EOL;
    }
    
    echo "" . PHP_EOL;
    echo "📋 INSTRUÇÕES PARA TESTE:" . PHP_EOL;
    echo "1. Acesse: http://localhost/versaoFinal/login.php" . PHP_EOL;
    echo "2. Use: teste@finalghost.com / 123456" . PHP_EOL;
    echo "3. Ou crie uma nova conta" . PHP_EOL;
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . PHP_EOL;
}
