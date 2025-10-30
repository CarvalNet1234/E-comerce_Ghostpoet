<?php
session_start();

// Verificar se o usuário está logado e é um administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Conectar ao banco de dados
try {
    $pdo = new PDO('mysql:host=localhost;dbname=GhostPoet_Final', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao acessar o banco de dados: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Painel de Gestão</title>
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #007bff !important;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .container {
            padding-top: 30px;
            text-align: center;
        }
        .btn-painel {
            display: block;
            width: 300px;
            margin: 20px auto;
            font-size: 18px;
            padding: 15px;
            border-radius: 8px;
            transition: background-color 0.3s, transform 0.3s;
            text-decoration: none;
        }
        .btn-painel:hover {
            background-color: #0056b3;
            color: #fff;
            transform: scale(1.05);
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-info {
            background-color: #17a2b8;
            border: none;
        }
        .btn-info:hover {
            background-color: #117a8b;
        }
        .btn-success {
            background-color: #28a745;
            border: none;
        }
        .btn-success:hover {
            background-color: #218838;
        }
        .btn-painel i {
            font-size: 24px;
            margin-right: 10px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand mx-auto" href="#">GhostPoet</a>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Terminar Sessão</a>
            </li>
        </ul>
    </nav>
    <div class="container">
        <h1>Bem-vindo ao Painel de Gestão</h1>
        <a href="adicionar_livro.php" class="btn btn-primary btn-painel"><i class="fas fa-book"></i> Adicionar Livro</a>
        <a href="conteudo.php" class="btn btn-info btn-painel"><i class="fas fa-edit"></i> Conteúdo</a>
        <a href="livros_criados.php" class="btn btn-success btn-painel"><i class="fas fa-list"></i> Livros Criados</a>
    </div>
</body>
</html>
