<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

$idioma = $_SESSION['idioma'] ?? 'pt';

// Textos
$textos = [
    'pt' => [
        'titulo' => 'Meu Perfil',
        'subtitle' => 'Gerencie suas informações pessoais',
        'informacoes_pessoais' => 'Informações Pessoais',
        'nome' => 'Nome Completo',
        'email' => 'Email',
        'telefone' => 'Telefone',
        'endereco' => 'Endereço',
        'cidade' => 'Cidade',
        'codigo_postal' => 'Código Postal',
        'alterar_senha' => 'Alterar Senha',
        'senha_atual' => 'Senha Atual',
        'nova_senha' => 'Nova Senha',
        'confirmar_senha' => 'Confirmar Nova Senha',
        'estatisticas' => 'Estatísticas',
        'total_pedidos' => 'Total de Pedidos',
        'total_gasto' => 'Total Gasto',
        'membro_desde' => 'Membro Desde',
        'ultimo_acesso' => 'Último Acesso',
        'salvar' => 'Salvar Alterações',
        'alterar_senha_btn' => 'Alterar Senha',
        'voltar' => 'Voltar ao Início',
        'sucesso' => 'Perfil atualizado com sucesso!',
        'senha_sucesso' => 'Senha alterada com sucesso!',
        'erro' => 'Erro ao atualizar perfil.',
        'senha_erro' => 'Erro ao alterar senha.',
        'senha_incorreta' => 'Senha atual incorreta.',
        'senhas_nao_coincidem' => 'As senhas não coincidem.',
        'campos_obrigatorios' => 'Todos os campos são obrigatórios.',
        'email_existe' => 'Este email já está em uso.',
        'minimo_caracteres' => 'A senha deve ter pelo menos 6 caracteres.'
    ],
    'en' => [
        'titulo' => 'My Profile',
        'subtitle' => 'Manage your personal information',
        'informacoes_pessoais' => 'Personal Information',
        'nome' => 'Full Name',
        'email' => 'Email',
        'telefone' => 'Phone',
        'endereco' => 'Address',
        'cidade' => 'City',
        'codigo_postal' => 'Postal Code',
        'alterar_senha' => 'Change Password',
        'senha_atual' => 'Current Password',
        'nova_senha' => 'New Password',
        'confirmar_senha' => 'Confirm New Password',
        'estatisticas' => 'Statistics',
        'total_pedidos' => 'Total Orders',
        'total_gasto' => 'Total Spent',
        'membro_desde' => 'Member Since',
        'ultimo_acesso' => 'Last Access',
        'salvar' => 'Save Changes',
        'alterar_senha_btn' => 'Change Password',
        'voltar' => 'Back to Home',
        'sucesso' => 'Profile updated successfully!',
        'senha_sucesso' => 'Password changed successfully!',
        'erro' => 'Error updating profile.',
        'senha_erro' => 'Error changing password.',
        'senha_incorreta' => 'Current password is incorrect.',
        'senhas_nao_coincidem' => 'Passwords do not match.',
        'campos_obrigatorios' => 'All fields are required.',
        'email_existe' => 'This email is already in use.',
        'minimo_caracteres' => 'Password must be at least 6 characters.'
    ]
];

$t = $textos[$idioma];

// Obter dados do usuário
$pdo = getPDO();
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: login.php');
    exit();
}

// Processar atualização do perfil
if ($_POST['action'] ?? '' === 'update_profile') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $codigo_postal = trim($_POST['codigo_postal'] ?? '');
    
    if (empty($nome) || empty($email)) {
        $_SESSION['error_message'] = $t['campos_obrigatorios'];
    } else {
        try {
            // Verificar se email já existe (exceto para o usuário atual)
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['usuario_id']]);
            
            if ($stmt->fetch()) {
                $_SESSION['error_message'] = $t['email_existe'];
            } else {
                // Atualizar perfil
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ?, endereco = ?, cidade = ?, codigo_postal = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone, $endereco, $cidade, $codigo_postal, $_SESSION['usuario_id']]);
                
                // Atualizar sessão
                $_SESSION['usuario_nome'] = $nome;
                $_SESSION['usuario_email'] = $email;
                
                $_SESSION['success_message'] = $t['sucesso'];
                header('Location: perfil.php');
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['error_message'] = $t['erro'];
        }
    }
}

// Processar alteração de senha
if ($_POST['action'] ?? '' === 'change_password') {
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    
    if (empty($senha_atual) || empty($nova_senha) || empty($confirmar_senha)) {
        $_SESSION['error_message'] = $t['campos_obrigatorios'];
    } elseif (strlen($nova_senha) < 6) {
        $_SESSION['error_message'] = $t['minimo_caracteres'];
    } elseif ($nova_senha !== $confirmar_senha) {
        $_SESSION['error_message'] = $t['senhas_nao_coincidem'];
    } elseif (!password_verify($senha_atual, $usuario['senha_hash'])) {
        $_SESSION['error_message'] = $t['senha_incorreta'];
    } else {
        try {
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET senha_hash = ? WHERE id = ?");
            $stmt->execute([$senha_hash, $_SESSION['usuario_id']]);
            
            $_SESSION['success_message'] = $t['senha_sucesso'];
            header('Location: perfil.php');
            exit();
        } catch (Exception $e) {
            $_SESSION['error_message'] = $t['senha_erro'];
        }
    }
}

// Obter estatísticas do usuário
$stmt = $pdo->prepare("SELECT COUNT(*) as total_pedidos, COALESCE(SUM(total), 0) as total_gasto FROM pedidos WHERE usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$estatisticas = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['titulo']; ?> - Ghost Poet</title>
    <link rel="stylesheet" href="assets/css/compiled.css">
    <link rel="icon" type="image/x-icon" href="logotipo/logotipo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-secondary-dark text-text-light min-h-screen">
    <!-- Header -->
    <header class="bg-black/90 backdrop-blur-sm border-b border-accent-orange/20 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="index.php" class="flex items-center space-x-2">
                        <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-8 h-8">
                        <span class="text-xl font-bold text-accent-orange">Ghost Poet</span>
                    </a>
                </div>
                
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="text-text-light hover:text-accent-orange transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Início' : 'Home'; ?>
                    </a>
                    <a href="book-details.php" class="text-text-light hover:text-accent-orange transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?>
                    </a>
                    <a href="carrinho.php" class="text-text-light hover:text-accent-orange transition-colors relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cartCount" class="absolute -top-2 -right-2 bg-accent-orange text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo obterContadorCarrinho($_SESSION['usuario_id']); ?>
                        </span>
                    </a>
                    <a href="pedidos.php" class="text-text-light hover:text-accent-orange transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Pedidos' : 'Orders'; ?>
                    </a>
                    <a href="perfil.php" class="text-accent-orange font-semibold">
                        <?php echo ($idioma === 'pt') ? 'Perfil' : 'Profile'; ?>
                    </a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <span class="text-text-light">
                        <?php echo ($idioma === 'pt') ? 'Olá' : 'Hello'; ?>, 
                        <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>
                    </span>
                    <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        <?php echo ($idioma === 'pt') ? 'Sair' : 'Logout'; ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-accent-orange mb-4">
                    <i class="fas fa-user mr-3"></i>
                    <?php echo $t['titulo']; ?>
                </h1>
                <p class="text-text-gray text-lg">
                    <?php echo $t['subtitle']; ?>
                </p>
            </div>

            <!-- Messages -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="bg-green-900 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($_SESSION['success_message']); ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="bg-red-900 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($_SESSION['error_message']); ?>
                    <?php unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Estatísticas -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                        <h2 class="text-xl font-semibold text-accent-orange mb-4">
                            <i class="fas fa-chart-bar mr-2"></i>
                            <?php echo $t['estatisticas']; ?>
                        </h2>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-text-light"><?php echo $t['total_pedidos']; ?>:</span>
                                <span class="font-semibold text-accent-orange"><?php echo $estatisticas['total_pedidos']; ?></span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-text-light"><?php echo $t['total_gasto']; ?>:</span>
                                <span class="font-semibold text-green-400">€<?php echo number_format($estatisticas['total_gasto'], 2); ?></span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-text-light"><?php echo $t['membro_desde']; ?>:</span>
                                <span class="font-semibold text-text-light"><?php echo date('d/m/Y', strtotime($usuario['data_criacao'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulários -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Informações Pessoais -->
                    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                        <h2 class="text-xl font-semibold text-accent-orange mb-4">
                            <i class="fas fa-user-edit mr-2"></i>
                            <?php echo $t['informacoes_pessoais']; ?>
                        </h2>
                        
                        <form method="POST" class="space-y-4">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['nome']; ?> *</label>
                                    <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none" required>
                                </div>
                                
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['email']; ?> *</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none" required>
                                </div>
                                
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['telefone']; ?></label>
                                    <input type="tel" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none">
                                </div>
                                
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['cidade']; ?></label>
                                    <input type="text" name="cidade" value="<?php echo htmlspecialchars($usuario['cidade'] ?? ''); ?>" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-text-light mb-2"><?php echo $t['endereco']; ?></label>
                                <input type="text" name="endereco" value="<?php echo htmlspecialchars($usuario['endereco'] ?? ''); ?>" 
                                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['codigo_postal']; ?></label>
                                    <input type="text" name="codigo_postal" value="<?php echo htmlspecialchars($usuario['codigo_postal'] ?? ''); ?>" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none">
                                </div>
                            </div>
                            
                            <button type="submit" class="bg-accent-orange text-white px-6 py-2 rounded-lg hover:bg-light-orange transition-colors">
                                <i class="fas fa-save mr-2"></i>
                                <?php echo $t['salvar']; ?>
                            </button>
                        </form>
                    </div>

                    <!-- Alterar Senha -->
                    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                        <h2 class="text-xl font-semibold text-accent-orange mb-4">
                            <i class="fas fa-lock mr-2"></i>
                            <?php echo $t['alterar_senha']; ?>
                        </h2>
                        
                        <form method="POST" class="space-y-4">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div>
                                <label class="block text-text-light mb-2"><?php echo $t['senha_atual']; ?> *</label>
                                <input type="password" name="senha_atual" 
                                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none" required>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['nova_senha']; ?> *</label>
                                    <input type="password" name="nova_senha" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none" required>
                                </div>
                                
                                <div>
                                    <label class="block text-text-light mb-2"><?php echo $t['confirmar_senha']; ?> *</label>
                                    <input type="password" name="confirmar_senha" 
                                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-text-light focus:border-accent-orange focus:outline-none" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-key mr-2"></i>
                                <?php echo $t['alterar_senha_btn']; ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="text-center mt-8">
                <a href="index.php" class="bg-gray-700 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <?php echo $t['voltar']; ?>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-black/90 backdrop-blur-sm border-t border-accent-orange/20 mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-8 h-8">
                    <span class="text-xl font-bold text-accent-orange">Ghost Poet</span>
                </div>
                <p class="text-text-gray">
                    <?php echo ($idioma === 'pt') ? 'Universo de Poesia e Literatura' : 'Universe of Poetry and Literature'; ?>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
