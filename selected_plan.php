<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleção de Planos de Leitura</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            text-align: center;
        }

        .heading {
            margin-bottom: 20px;
        }

        .heading h1 {
            font-size: 2.5em;
            color: #333;
        }

        .pricing-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
            background-color: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: left;
            width: 280px;
            transition: transform 0.3s;
            margin-bottom: 20px;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .plan-title {
            font-size: 1.5em;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .plan-price {
            font-size: 2em;
            font-weight: 600;
            color: #00aaff;
            margin-bottom: 15px;
        }

        .features {
            list-style: none;
            margin-bottom: 20px;
        }

        .features li {
            font-size: 1em;
            margin-bottom: 10px;
            color: #555;
        }

        .features li i {
            color: #00aaff;
            margin-right: 8px;
        }

        .select-btn {
            background-color: #00aaff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
            display: block;
            margin: 0 auto;
        }

        .select-btn:hover {
            background-color: #0088cc;
        }

        @media (max-width: 768px) {
            .heading h1 {
                font-size: 2em;
            }

            .pricing-container {
                flex-direction: column;
                align-items: center;
            }

            .features {
                padding-left: 0;
            }
        }
    </style>
    <script>
        function verificarCadastro() {
            // Aqui você deve verificar se o usuário está cadastrado
            // Por exemplo, utilizando uma variável global ou checando o status via AJAX

            const usuarioCadastrado = false; // Substitua com a verificação real

            if (usuarioCadastrado) {
                window.location.href = 'payment/checkout.php';
            } else {
                window.location.href = 'login.php'; // Altere para a sua página de login
            }
        }
    </script>
</head>
<body>
    <div class="heading">
        <h2>Escolha um Plano Ghost</h2>
    </div>

    <div class="pricing-container">
        <!-- Plano GhostMin -->
        <div class="card">
            <h5 class="plan-title" style="text-align:center;">GhostMin</h5>
            <p class="plan-price" style="text-align:center;">Free</p>
            <hr>
            <ul class="features">
                <li><i class="fas fa-book"></i> Acesso limitado aos poemas</li>
                <li><i class="fas fa-user-check"></i> 5 Poemas por livro</li>
                <li><i class="fas fa-headset"></i> Suporte por e-mail</li>
                <li><i class="fas fa-tags"></i> Recomendações personalizadas</li>
            </ul>
        </div>

        <!-- Plano GhostPremium -->
        <div class="card">
            <h2 class="plan-title" style="text-align:center;">GhostPremium</h2>
            <p class="plan-price" style="text-align:center;">&euro; 3,99</p>
            <hr>
            <ul class="features">
                <li><i class="fas fa-book"></i> Acesso ilimitado a todos os livros</li>
                <li><i class="fas fa-user-check"></i> Acesso ao Poemário</li>
                <li><i class="fas fa-clock"></i> Leitura sem restrição de tempo</li>
                <li><i class="fas fa-headset"></i> Suporte prioritário 24/7</li>
                <li><i class="fas fa-tags"></i> Recomendações personalizadas avançadas</li>
            </ul>
            <button class="select-btn"><a href="verificar_sessao.php" style="text-decoration:none; color:white;">Selecionar</a></button>
        </div>
    </div>
</body>
</html>
