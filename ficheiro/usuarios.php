<?php
session_start();
require_once 'classes/crud_usuarios.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);
    $termos = filter_input(INPUT_POST, 'termos', FILTER_SANITIZE_STRING);

    if ($nome && $email && $senha && $termos) {
        $dadosExistentes = crud_usuarios::get_usuario_by_email($email);
        if (!$dadosExistentes) {
            if (crud_usuarios::create_usuario($nome, $email, $senha)) {
                $_SESSION['cadastro_sucesso'] = true;
                echo "<script>
                    alert('Cadastro realizado com sucesso!');
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 2000);
                </script>";
                exit;
            } else {
                $error_message = "Erro ao criar conta. Tente novamente.";
            }
        } else {
            $error_message = "Este e-mail já está cadastrado.";
        }
    } else {
        $error_message = "Por favor, preencha todos os campos corretamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GhostPoet - Cadastro</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6c757d);
            color: #2c3e50;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Roboto', sans-serif;
        }

        .container {
            max-width: 450px;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        h2 {
            color: #007bff;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            color: #2c3e50;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            border-radius: 8px;
            font-size: 18px;
            padding: 12px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .alert-danger {
            background-color: #e74c3c;
            color: #fff;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success-icon {
            color: #28a745;
            font-size: 26px;
            text-align: center;
            margin-bottom: 15px;
        }

        .form-check-label a {
            color: #007bff;
            text-decoration: none;
        }

        .form-check-label a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Crie sua conta</h2>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['cadastro_sucesso']) && $_SESSION['cadastro_sucesso']): ?>
            <div class="text-center mb-3 success-icon">
                <i class="fas fa-check-circle"></i> Cadastro realizado com sucesso! <a href="login.php">Clique aqui para fazer login</a>
            </div>
            <?php unset($_SESSION['cadastro_sucesso']); ?>
        <?php endif; ?>
        <form method="POST" action="#">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" id="nome" placeholder="Insira seu nome" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Endereço de E-Mail</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Insira seu e-mail" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" placeholder="Insira sua senha" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="termos" class="form-check-input" id="termos" required>
                <label class="form-check-label" for="termos">
                    Eu aceito os <a href="termos_de_uso.php" target="_blank">Termos de Uso</a> e <a href="privacidade.php" target="_blank">Política de Privacidade</a>.
                </label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
        </form>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
