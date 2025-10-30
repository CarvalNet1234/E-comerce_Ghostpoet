<?php
// Estabelecer conexão com o banco de dados
$servername = "localhost";
$username = "u548182303_Ghost";
$password = "Ghost2002.";
$dbname = "u548182303_Ghost_pt";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Variáveis de mensagens para mostrar no balão
$message = "";
$message_class = "";

// Definir o idioma com base no parâmetro lang da URL
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'pt'; // Default para português

// Verificar se o e-mail foi enviado via POST
if (isset($_POST['email'])) {
    // Obter o e-mail enviado via POST e sanitizar
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validar se o e-mail tem o formato correto
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = ($lang == 'pt') ? "Endereço de e-mail inválido." : "Invalid email address.";
        $message_class = "error-message"; // Classe de erro
    } else {
        // Verificar se o e-mail já existe na tabela
        $sql = "SELECT * FROM poemas_diarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Se o e-mail já existir, não adicionar
        if ($result->num_rows > 0) {
            $message = ($lang == 'pt') ? "Este e-mail já está registrado." : "This email is already registered.";
            $message_class = "warning-message"; // Classe de aviso
        } else {
            // Inserir o novo e-mail
            $sql = "INSERT INTO poemas_diarios(email) VALUES (?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            if ($stmt->execute()) {
                $message = ($lang == 'pt') ? "Obrigado por se inscrever!" : "Thank you for subscribing!";
                $message_class = "success-message"; // Classe de sucesso
            } else {
                $message = ($lang == 'pt') ? "Erro ao registrar o e-mail." : "Error registering the email.";
                $message_class = "error-message"; // Classe de erro
            }
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghost Poet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    	<link rel="shortcut icon" type="image/x-icon" href="logotipo/logotipo.ico" />
    <style>
        /* CSS Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Background e container principal */
        body {
            font-family: Arial, sans-serif;
            background: #1e2a38;
            color: #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .newsletter-container {
            background-color: #2d3e50;
            padding: 40px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        /* Sino de notificação */
        .notification-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 24px;
            color: #6c63ff;
            animation: shake 1s infinite;
        }

        @keyframes shake {
            0%, 100% { transform: rotate(0); }
            25% { transform: rotate(-15deg); }
            50% { transform: rotate(15deg); }
            75% { transform: rotate(-15deg); }
        }

        /* Cabeçalho e descrição */
        h3 {
            color: #f3f4f6;
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        p {
            color: #d1d5db;
            font-size: 18px;
            margin-bottom: 25px;
        }

        /* Campo de entrada de email e botão */
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #3b4a5a;
            border-radius: 5px;
            background-color: #ffffff;
            color: #000000;
            font-size: 16px;
        }

        input[type="email"]::placeholder {
            color: #000000;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #6c63ff;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-bottom: 15px;
        }

        button:hover {
            background-color: #5a54cc;
        }

        /* Botão de voltar à home */
        .home-btn {
            width: 100%;
            padding: 14px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.3s ease-in-out;
        }

        .home-btn:hover {
            background-color: #357ab7;
            transform: scale(1.05);
        }

        .home-btn i {
            margin-right: 8px;
        }

        /* Balão de mensagem */
        .message-bubble {
            display: none;
            padding: 10px;
            margin-top: 15px;
            font-size: 16px;
            color: #fff;
            border-radius: 5px;
            transition: opacity 0.3s ease;
            position: relative;
        }

        .success-message { background-color: #34d399; }
        .warning-message { background-color: #fbbf24; }
        .error-message { background-color: #f87171; }

        .message-bubble.show {
            display: block;
            opacity: 1;
        }

        .message-bubble.fade-out {
            opacity: 0;
            transition: opacity 1s ease;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .newsletter-container {
                padding: 30px;
            }
            
            h3 {
                font-size: 24px;
            }

            p {
                font-size: 16px;
            }

            input[type="email"] {
                font-size: 14px;
            }

            button {
                font-size: 16px;
            }

            .home-btn {
                font-size: 16px;
            }
        }
    </style>
    <script>
        // Função para esconder a mensagem depois de 5 segundos
        function hideMessage() {
            const messageBubble = document.getElementById('messageBubble');
            messageBubble.classList.add('fade-out');
            setTimeout(function() {
                messageBubble.style.display = 'none';
            }, 1000); // Esconde após 1 segundo (tempo da transição de fade)
        }

        window.onload = function() {
            const messageBubble = document.getElementById('messageBubble');
            if (messageBubble.textContent) {
                messageBubble.classList.add('show');
                setTimeout(hideMessage, 5000); // Desaparece após 5 segundos
            }
        };
    </script>
</head>
<body>

    <div class="newsletter-container">
        <!-- Balão de mensagem (topo da página) -->
        <p class="message-bubble <?php echo $message_class; ?>" id="messageBubble">
            <?php echo $message; ?>
        </p>

        <i class="fas fa-bell notification-icon"></i>
        
        <h3 id="heading" style="color:orange;">
            <?php echo ($lang == 'pt') ? 'Receba Poemas Diários' : 'Receive Daily Poems'; ?>
        </h3>

        <p id="subheading"><?php echo ($lang == 'pt') ? 'Assine a minha newsletter e receba um poema diário diretamente na sua caixa de entrada!' : 'Subscribe to my newsletter and receive a daily poem directly to your inbox!'; ?></p>
        
        <!-- Formulário para e-mail -->
        <form method="post" action="">
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit"><?php echo ($lang == 'pt') ? 'Inscrever-se' : 'Subscribe'; ?></button>
        </form><br>
        <!-- Botão para voltar à home -->
        <a href="/" class="home-btn" Style="margin-top:5px;">
            <i class="fas fa-home"></i><?php echo ($lang == 'pt') ? 'Página Inicial' : 'Home Page'; ?>
        </a>
    </div>

</body>
</html>
