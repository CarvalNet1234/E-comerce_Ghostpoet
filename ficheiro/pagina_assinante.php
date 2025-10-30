<?php
session_start();

// Verificar se o usuário está logado e é um assinante
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'normal') {
    header("Location: login.php");
    exit();
}

// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Nome do usuário
$usuario_nome = $_SESSION['nome'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Página do Assinante - GhostPoet</title>
    <style>
        .package-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            padding: 20px;
            margin-bottom: 20px;
        }

        .package-header {
            background-color: #007bff;
            color: #fff;
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .navbar {
            background-color: #007bff;
            padding: 10px;
        }

        .navbar-brand {
            color: #fff;
            text-align: center;
            flex: 1;
        }

        .navbar-nav {
            flex: 1;
            justify-content: center;
        }

        .navbar-nav .nav-link {
            color: #fff;
        }

        .navbar-nav .nav-link:hover {
            color: #d3d3d3;
        }

        .profile-info {
            background-color: #f1f1f1;
            padding: 20px;
            border-radius: 8px;
        }

        .profile-info h4 {
            margin-bottom: 15px;
        }

        .profile-info p {
            margin: 10px 0;
        }

        .btn-back {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-back:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                text-align: left;
            }

            .navbar-nav {
                justify-content: flex-start;
            }

            .package-card {
                padding: 15px;
            }

            .profile-info {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="#">GhostPoet</a>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="btn-back" href="index.php">Voltar ao Índice</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Terminar Sessão</a>
            </li>
        </ul>
    </nav>
    <div class="container mt-4">
        <h2 class="mb-4">Sua Página de Assinante</h2>
        <div class="row">
            <!-- Pacote Único -->
            <div class="col-md-8 mb-4">
                <div class="package-card">
                    <div class="package-header">
                        <h4>Pacote Exclusivo</h4>
                    </div>
                    <div class="package-body">
                        <p>Com o Pacote Exclusivo, você terá acesso a todos os nossos livros de poemas. Aproveite uma vasta coleção de poemas com temas variados e descubra novos autores e obras que irão enriquecer sua leitura.</p>
                        <ul>
                            <li>Acesso completo a todos os livros de poemas.</li>
                            <li>Atualizações constantes com novos livros.</li>
                            <li>Benefícios exclusivos para assinantes.</li>
                        </ul>
                        <h5>Preço: R$29,99/mês</h5>
                        <p>Você pode cancelar a assinatura a qualquer momento.</p>
                    </div>
                    <div class="package-footer text-center">
                        <a href="assinatura.php?pacote=exclusivo" class="btn btn-primary">Assinar Agora</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
