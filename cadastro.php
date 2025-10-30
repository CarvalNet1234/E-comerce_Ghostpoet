<?php
session_start();

// Carregar configuração do banco de dados
require_once 'config/database.php';

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
} catch (Exception $e) {
    error_log("Erro na conexão: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
}

$mensagem = ""; // Variável para armazenar a mensagem de confirmação ou erro

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Verificar se o e-mail já está cadastrado
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $mensagem = "Este email já se encontra cadastrado!";
    } else {
        // Gerar código de confirmação
        $codigo_confirmacao = bin2hex(random_bytes(16)); // Gera um código aleatório
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT); // Hash da senha

        // Inserir usuário no banco de dados
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash, codigo_confirmacao) VALUES (?, ?, ?, ?)");
        if (!$stmt->execute([$nome, $email, $senha_hash, $codigo_confirmacao])) {
            $mensagem = 'Erro ao cadastrar o usuário. Por favor, tente novamente.';
        } else {
            $mensagem = 'Cadastro realizado com sucesso! Você pode fazer login agora.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Ghost Poet Bookstore</title>
    <link rel="shortcut icon" href="logotipo/logotipo.ico">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bookstore CSS -->
    <link rel="stylesheet" href="css_bookstroe/style.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
        }
        
        .register-container {
            background: rgba(30, 30, 30, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 174, 96, 0.3);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: var(--green);
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 0 0 20px rgba(39, 174, 96, 0.5);
        }
        
        .logo i {
            color: var(--green);
            margin-right: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #f5f5f5;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid rgba(39, 174, 96, 0.3);
            border-radius: 10px;
            background: rgba(45, 45, 45, 0.8);
            color: #f5f5f5;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 20px rgba(39, 174, 96, 0.3);
            background: rgba(45, 45, 45, 0.9);
        }
        
        .register-btn {
            width: 100%;
            padding: 15px;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .register-btn:hover {
            background: var(--dark-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(39, 174, 96, 0.4);
        }
        
        .success-message {
            background: rgba(39, 174, 96, 0.2);
            border: 1px solid rgba(39, 174, 96, 0.5);
            color: #6bcf7f;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .error-message {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ff6b6b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .links {
            text-align: center;
            margin-top: 20px;
        }
        
        .links a {
            color: var(--green);
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        
        .links a:hover {
            color: var(--dark-color);
        }
        
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--green);
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: var(--dark-color);
            transform: translateY(-2px);
        }
        
        .row {
            display: flex;
            gap: 15px;
        }
        
        .col-6 {
            flex: 1;
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
    
    <div class="register-container">
        <div class="logo">
            <h1><i class="fas fa-book"></i> Ghost Poet Bookstore</h1>
        </div>
        
        <?php if ($mensagem): ?>
            <?php if (strpos($mensagem, 'sucesso') !== false): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php else: ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required minlength="6">
            </div>
            
            <button type="submit" class="register-btn">
                <i class="fas fa-user-plus"></i> Criar Conta
            </button>
        </form>
        
        <div class="links">
            <a href="index.php">Voltar ao Início</a>
            <a href="login.php">Já tenho conta</a>
        </div>
    </div>
</body>
</html>