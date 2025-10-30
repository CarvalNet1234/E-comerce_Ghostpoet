<?php
session_start(); // Inicia a sessão

// Verifica se o usuario_id está definido na sessão
if (!isset($_SESSION['usuario_id'])) {
    // Redireciona para a página de login ou uma página de erro se o usuário não estiver autenticado
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id']; // Obtém o usuario_id da sessão
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formas de Pagamento</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Estilos Globais */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f4f8;
        }

        .container {
            background-color: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 450px;
            width: 100%;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .payment-options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .option {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            transition: border-color 0.3s ease, background-color 0.3s ease;
            cursor: pointer;
        }

        .option:hover {
            border-color: #3498db;
            background-color: #ecf5fd;
        }

        .payment-icon {
            width: 40px;
            margin-right: 1rem;
        }

        label {
            display: flex;
            align-items: center;
            cursor: pointer;
            width: 100%;
        }

        input[type="radio"] {
            display: none;
        }

        .option.available input[type="radio"]:checked + label {
            background-color: #3498db;
            color: white;
            border-radius: 8px;
        }

        .unavailable {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .pay-button {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 50px;
            background-color: #3498db;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .pay-button:hover {
            background-color: #2980b9;
        }

        .back-button {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 50px;
            background-color: #e0e0e0;
            color: #333;
            font-size: 1.2rem;
            margin-top: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #b3b3b3;
        }

        /* Estilo Responsivo */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }

            h2 {
                font-size: 1.8rem;
            }

            .pay-button, .back-button {
                font-size: 1rem;
            }
        }
    </style>
    <script>
        function proceedToPayment() {
            const selectedPayment = document.querySelector('input[name="payment"]:checked');
            if (selectedPayment) {
                window.location.href = `payment/checkout.php?plano=GhostPremium&usuario_id=<?php echo $usuario_id; ?>`;
            } else {
                alert("Por favor, selecione uma forma de pagamento.");
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Escolha uma Forma de Pagamento</h2>
        <div class="payment-options">
            <div class="option available">
                <input type="radio" id="paypal" name="payment" value="paypal" checked>
                <label for="paypal">
                    <img src="icones/paypal-color-svgrepo-com.svg" alt="PayPal" class="payment-icon">
                    <span><strong>PayPal</strong></span>
                </label>
            </div>
            <div class="option unavailable">
                <input type="radio" id="credit-card" name="payment" value="credit-card" disabled>
                <label for="credit-card">
                    <img src="icones/credit-card-svgrepo-com.svg" alt="Cartão de Crédito" class="payment-icon">
                    <span>Cartão de Crédito (Indisponível)</span>
                </label>
            </div>
            <div class="option unavailable">
                <input type="radio" id="debit-card" name="payment" value="debit-card" disabled>
                <label for="debit-card">
                    <img src="icones/multicaixa-express.png" alt="Cartão de Débito" class="payment-icon">
                    <span>Multicaixa Express (Indisponível)</span>
                </label>
            </div>
        </div>
        <button class="pay-button" onclick="proceedToPayment()">Continuar com o Pagamento</button>
        <a href="selected_plan.php"><button class="back-button">Voltar</button></a>
    </div>
</body>
</html>
