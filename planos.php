<?php
session_start();
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost', 'u548182303_Ghostpoet', 'Ghostpoet2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php'); // Redirecionar para o login se o usuário não estiver logado
    exit();
}

$user_id = $_SESSION['usuario_id'];

// Consultar a tabela de assinaturas para verificar se o usuário tem uma assinatura ativa
$sql = "SELECT ativo FROM assinaturas WHERE usuario_id = :usuario_id AND ativo = 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['usuario_id' => $user_id]);
$assinaturaAtiva = $stmt->fetch(PDO::FETCH_ASSOC);

// Se o usuário não tem uma assinatura ativa, redireciona para a página de pagamento
if (!$assinaturaAtiva) {
    header('Location: formas_pagamento.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Plano Ativo - Ghost Poetry</title>
    <link rel="stylesheet" href="planos.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Estilos Globais */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #1C1C1C; /* Fundo preto para destacar o dourado */
            color: #FFF;
            justify-content: center;
            align-items: center;
        }

        header {
            background-color: #2C3E50;
            padding: 2rem 0;
            text-align: center;
            width: 100%;
            margin-bottom: 3rem;
        }

        h1 {
            font-size: 3.5rem;
            color: #FFD700; /* Dourado */
            margin: 0;
            letter-spacing: 1px;
        }

        .plan-container {
            display: flex;
            justify-content: center;
            padding: 2rem;
        }

        .plan-card {
            background-color: #1E1E1E; /* Fundo preto profundo */
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 6px 12px rgba(255, 215, 0, 0.3); /* Brilho dourado */
            width: 400px;
            text-align: left; /* Alinhado à esquerda */
            border: 2px solid #FFD700; /* Borda dourada */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(255, 215, 0, 0.5); /* Realce dourado */
        }

        .premium {
            background: linear-gradient(135deg, #333333, #555555); /* Fundo preto com cinza sofisticado */
            color: white;
        }

        .plan-card h2 {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
            color: white; /* Título em branco */
        }

        .features {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
            color: white !important;
        }

        .features li {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            text-align: left; /* Itens alinhados à esquerda */
        }

        .select-btn {
            text-decoration: none;
            padding: 1rem 2rem;
            background-color: #FFD700; /* Dourado para o botão */
            color: black;
            border-radius: 50px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            display: inline-block;
            font-size: 1.1rem;
            cursor: pointer;
        }

        footer {
            margin-top: auto;
            background-color: #2C3E50;
            color: #fff;
            text-align: center;
            padding: 1.5rem;
            font-size: 0.9rem;
            box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        footer p {
            margin: 0;
        }

        .verified {
            font-size: 1.6rem;
            color: #32CD32; /* Verde para o "Verificado" */
            margin-left: 10px;
            vertical-align: middle;
        }

        /* Acessório dourado */
        .accessory {
            font-size: 5rem;
            color: #FFD700;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>GhostPremium</h1>
    </header>

    <section class="plan-container">
        <!-- GhostPremium -->
        <div class="plan-card premium">
            <h2>Plano Activo 
                <span class="verified">✔ Verificado</span>
            </h2>
            <a href="index-plan.php" class="select-btn">Voltar</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Ghost Poet. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
