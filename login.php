<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';

$idioma = $_SESSION['idioma'] ?? 'pt';

// Obter conexão com a base de dados
$pdo = getDB();

// Processar login
if (($_POST['action'] ?? '') === 'login') {
    // Anti brute-force básico
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0);
    $_SESSION['last_login_attempt'] = ($_SESSION['last_login_attempt'] ?? 0);
    $now = time();
    if ($_SESSION['login_attempts'] >= 5 && ($now - $_SESSION['last_login_attempt']) < 300) {
        $erro = ($idioma === 'pt') ? 'Muitas tentativas. Tente novamente em alguns minutos.' : 'Too many attempts. Try again later.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        
        // Validação de formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
            $erro = ($idioma === 'pt') ? 'Credenciais inválidas' : 'Invalid credentials';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, nome, email, senha_hash FROM usuarios WHERE email = ?");
                $stmt->execute([$email]);
                $usuario = $stmt->fetch();
                
                $ok = $usuario && password_verify($senha, $usuario['senha_hash']);
                if ($ok) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int)$usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_email'] = $usuario['email'];
                    $_SESSION['login_attempts'] = 0;
                    
                    // Redirecionar para página anterior ou padrão, prevenindo open redirect
                    $return_url = $_GET['return'] ?? 'index.php';
                    if (preg_match('~^https?://~i', $return_url)) { // bloquear URLs absolutas externas
                        $return_url = 'index.php';
                    }
                    if (strpos($return_url, 'paypal_checkout') !== false) {
                        $return_url = 'paypal_checkout_simple.php';
                    }
                    header('Location: ' . $return_url);
                    exit();
                } else {
                    $_SESSION['login_attempts']++;
                    $_SESSION['last_login_attempt'] = $now;
                    $erro = ($idioma === 'pt') ? 'Email ou senha incorretos' : 'Incorrect email or password';
                }
            } catch (PDOException $e) {
                $erro = ($idioma === 'pt') ? 'Erro no sistema' : 'System error';
            }
        }
    }
}

// Processar cadastro
if ($_POST['action'] ?? '' === 'register') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $codigo_postal = $_POST['codigo_postal'] ?? '';
    
    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = ($idioma === 'pt') ? 'Preencha todos os campos obrigatórios' : 'Fill in all required fields';
    } else {
        try {
            // Verificar se email já existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $erro = ($idioma === 'pt') ? 'Email já cadastrado' : 'Email already registered';
            } else {
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash, tipo) VALUES (?, ?, ?, 'normal')");
                $stmt->execute([$nome, $email, $senha_hash]);
                
                $sucesso = ($idioma === 'pt') ? 'Cadastro realizado com sucesso! Faça login.' : 'Registration successful! Please login.';
            }
        } catch (PDOException $e) {
            $erro = ($idioma === 'pt') ? 'Erro no cadastro' : 'Registration error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($idioma === 'pt') ? 'Login - Ghost Poet' : 'Login - Ghost Poet'; ?></title>
    <link rel="icon" type="image/x-icon" href="logotipo/logotipo.ico">
    <link rel="shortcut icon" type="image/x-icon" href="logotipo/logotipo.ico">
    <link rel="stylesheet" href="assets/css/compiled.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .form-container {
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: translateX(0);
        }
        .form-container.slide-left {
            transform: translateX(-100%);
        }
        .form-container.slide-right {
            transform: translateX(100%);
        }
        #registerForm {
            display: none;
        }
        .tab-active {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            box-shadow: 0 4px 15px rgba(251, 146, 60, 0.4);
        }
        .tab-inactive {
            background: rgba(55, 65, 81, 0.8);
            transition: all 0.3s ease;
        }
        .tab-inactive:hover {
            background: rgba(75, 85, 99, 0.8);
        }
        .form-field {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .form-field.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <!-- Logo com Animação -->
        <div class="text-center mb-8 floating-animation">
            <div class="w-20 h-20 bg-accent-orange rounded-full flex items-center justify-center mx-auto mb-4 shadow-2xl">
                <img src="logotipo/logotipo.ico" alt="Ghost Poet" class="w-12 h-12">
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Ghost Poet</h1>
            <p class="text-gray-400"><?php echo ($idioma === 'pt') ? 'Sua livraria digital' : 'Your digital bookstore'; ?></p>
        </div>

        <!-- Tabs com Transições -->
        <div class="flex mb-6 rounded-lg overflow-hidden">
            <button id="loginTab" class="flex-1 py-3 px-4 text-white font-medium tab-active transition-all duration-300">
                <i class="fas fa-sign-in-alt mr-2"></i>
                <?php echo ($idioma === 'pt') ? 'Login' : 'Login'; ?>
            </button>
            <button id="registerTab" class="flex-1 py-3 px-4 text-white font-medium tab-inactive transition-all duration-300">
                <i class="fas fa-user-plus mr-2"></i>
                <?php echo ($idioma === 'pt') ? 'Cadastro' : 'Register'; ?>
            </button>
        </div>
        
        <!-- Container dos Formulários -->
        <div class="relative overflow-hidden">
            <!-- Mensagens -->
            <div id="messageContainer" class="mb-4">
                <?php if (isset($erro)): ?>
                    <div class="bg-red-500/20 border border-red-500/50 text-red-300 px-4 py-3 rounded-lg animate-pulse">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?php echo $erro; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($sucesso)): ?>
                    <div class="bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-lg animate-pulse">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?php echo $sucesso; ?>
                    </div>
                <?php endif; ?>
            </div>
        
            <!-- Formulário de Login -->
            <div id="loginForm" class="form-container glass-effect rounded-xl p-6">
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-envelope mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Email' : 'Email'; ?>
                        </label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                                </div>
            
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-lock mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Senha' : 'Password'; ?>
                        </label>
                        <input type="password" name="senha" required 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                                </div>
            
                    <div class="form-field">
                        <button type="submit" class="w-full bg-accent-orange text-white py-3 rounded-lg font-medium hover:bg-orange-600 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Entrar' : 'Login'; ?>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Formulário de Cadastro -->
            <div id="registerForm" class="form-container glass-effect rounded-xl p-6">
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-user mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Nome Completo *' : 'Full Name *'; ?>
                        </label>
                        <input type="text" name="nome" required 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                    </div>
                    
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-envelope mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Email *' : 'Email *'; ?>
                        </label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                    </div>
                    
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-lock mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Senha *' : 'Password *'; ?>
                        </label>
                        <input type="password" name="senha" required 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                    </div>
                    
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-phone mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Telefone' : 'Phone'; ?>
                        </label>
                        <input type="tel" name="telefone" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                    </div>
                    
                    <div class="form-field">
                        <label class="block text-white text-sm font-medium mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Endereço' : 'Address'; ?>
                        </label>
                        <textarea name="endereco" rows="2" 
                                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-field">
                            <label class="block text-white text-sm font-medium mb-2">
                                <i class="fas fa-city mr-2"></i>
                                <?php echo ($idioma === 'pt') ? 'Cidade' : 'City'; ?>
                            </label>
                            <input type="text" name="cidade" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                        </div>
                        <div class="form-field">
                            <label class="block text-white text-sm font-medium mb-2">
                                <i class="fas fa-mail-bulk mr-2"></i>
                                <?php echo ($idioma === 'pt') ? 'Código Postal' : 'Postal Code'; ?>
                            </label>
                            <input type="text" name="codigo_postal" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:border-accent-orange focus:outline-none transition-all duration-300">
                        </div>
                    </div>
                    
                    <div class="form-field">
                        <button type="submit" class="w-full bg-accent-orange text-white py-3 rounded-lg font-medium hover:bg-orange-600 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-user-plus mr-2"></i>
                            <?php echo ($idioma === 'pt') ? 'Cadastrar' : 'Register'; ?>
            </button>
                    </div>
        </form>
            </div>
        </div>

        <!-- Link para voltar -->
        <div class="text-center mt-8">
            <a href="index.php" class="text-gray-400 hover:text-white transition-colors duration-300 group">
                <i class="fas fa-arrow-left mr-2 group-hover:transform group-hover:-translate-x-1 transition-transform"></i>
                <?php echo ($idioma === 'pt') ? 'Voltar ao início' : 'Back to home'; ?>
            </a>
        </div>
    </div>

    <script>
        // Elementos
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const formFields = document.querySelectorAll('.form-field');

        // Função para animar campos do formulário
        function animateFormFields(form) {
            const fields = form.querySelectorAll('.form-field');
            fields.forEach((field, index) => {
                setTimeout(() => {
                    field.classList.add('visible');
                }, index * 100);
            });
        }

        // Função para alternar entre formulários
        function switchForm(activeForm, inactiveForm, activeTab, inactiveTab) {
            // Animar saída do formulário atual
            activeForm.style.opacity = '0';
            activeForm.style.transform = 'translateX(100%)';
            
            setTimeout(() => {
                // Esconder formulário atual
                activeForm.style.display = 'none';
                activeForm.style.opacity = '0';
                activeForm.style.transform = 'translateX(0)';
                
                // Mostrar novo formulário
                inactiveForm.style.display = 'block';
                inactiveForm.style.opacity = '0';
                inactiveForm.style.transform = 'translateX(-100%)';
                
                setTimeout(() => {
                    inactiveForm.style.opacity = '1';
                    inactiveForm.style.transform = 'translateX(0)';
                    
                    // Animar campos do novo formulário
                    animateFormFields(inactiveForm);
                }, 50);
            }, 300);
            
            // Atualizar tabs
            activeTab.classList.remove('tab-active');
            activeTab.classList.add('tab-inactive');
            inactiveTab.classList.remove('tab-inactive');
            inactiveTab.classList.add('tab-active');
        }

        // Função para limpar mensagens
        function clearMessages() {
            const messageContainer = document.getElementById('messageContainer');
            if (messageContainer) {
                messageContainer.innerHTML = '';
            }
        }

        // Função para mostrar formulário de cadastro
        function showRegisterForm() {
            clearMessages();
            
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
            registerForm.style.opacity = '1';
            registerForm.style.transform = 'translateX(0)';
            registerForm.style.position = 'relative';
            
            // Animar campos
            animateFormFields(registerForm);
            
            // Atualizar tabs
            loginTab.classList.remove('tab-active');
            loginTab.classList.add('tab-inactive');
            registerTab.classList.remove('tab-inactive');
            registerTab.classList.add('tab-active');
        }

        // Função para mostrar formulário de login
        function showLoginForm() {
            clearMessages();
            
            registerForm.style.display = 'none';
            loginForm.style.display = 'block';
            loginForm.style.opacity = '1';
            loginForm.style.transform = 'translateX(0)';
            loginForm.style.position = 'relative';
            
            // Animar campos
            animateFormFields(loginForm);
            
            // Atualizar tabs
            registerTab.classList.remove('tab-active');
            registerTab.classList.add('tab-inactive');
            loginTab.classList.remove('tab-inactive');
            loginTab.classList.add('tab-active');
        }

        // Event listeners
        loginTab.addEventListener('click', function() {
            showLoginForm();
        });

        registerTab.addEventListener('click', function() {
            showRegisterForm();
        });

        // Animar campos iniciais
        document.addEventListener('DOMContentLoaded', function() {
            animateFormFields(loginForm);
        });

        // Efeito de hover nos inputs
        document.querySelectorAll('input, textarea').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 0 20px rgba(251, 146, 60, 0.3)';
            });
            
            input.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>