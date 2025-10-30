<?php
session_start();
require '../vendor/autoload.php'; // Inclua o autoloader do Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Conectar ao banco de dados
try {
  	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    error_log("Erro ao acessar o banco de dados: " . $e->getMessage());
    die("Erro ao acessar o banco de dados.");
}


function sendEmail($to, $subject, $message_pt, $titulo_pt, $texto_pt, $titulo_en, $texto_en) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'suporte@ghostpoet.pt';
        $mail->Password = 'Suporte2002.';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom('suporte@ghostpoet.pt', 'GhostPoet');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;

        // Corpo do e-mail com conteúdo em português e inglês
        $mail->Body = "
        <html>
        <head>
            <style>
                body {
                    font-family: 'Verdana', sans-serif;
                    background-color: #181818;
                    color: #E0E0E0;
                    margin: 0;
                    padding: 0;
                    line-height: 1.6;
                    text-align: center;
                }
                .content {
                    background-color: #1E1E1E;
                    padding: 30px;
                    border-radius: 8px;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
                    width: 90%;
                    max-width: 700px;
                    margin: 20px auto;
                }
                .poem-title {
                    font-size: 20px;
                    font-weight: bold;
                    color: #FF8C00;
                    margin-top: 0;
                    margin-bottom: 15px;
                    letter-spacing: 1px;
                    text-transform: uppercase;
                    padding-bottom: 5px;
                    display: inline-block;
                }
                .poem-text {
                    font-size: 16px;
                    color: #D3D3D3;
                    line-height: 1.8;
                    margin: 0 15px;
                    text-align: left;
                }
                .footer {
                    background-color: #333;
                    padding: 15px 0;
                    font-size: 14px;
                    color: #FFF;
                    text-align: center;
                    border-top: 1px solid #444;
                    margin-top: 20px;
                }
                .footer a {
                    color: #FF8C00;
                    text-decoration: none;
                    font-weight: bold;
                }
                .footer a:hover {
                    text-decoration: underline;
                }
                @media (max-width: 600px) {
                    .poem-title {
                        font-size: 18px;
                    }
                    .poem-text {
                        font-size: 14px;
                    }
                }
            </style>
        </head>
        <body>
            <div class='content'>
                <div class='poem-title'>" . htmlspecialchars($titulo_pt) . "</div>
                <div class='poem-text'>" . nl2br(htmlspecialchars($texto_pt)) . "</div>
                <hr>
                <div class='poem-title'>" . htmlspecialchars($titulo_en) . "</div>
                <div class='poem-text'>" . nl2br(htmlspecialchars($texto_en)) . "</div>
            </div>
            <div class='footer'>
                <p>Ver mais poemas em:</p>
                <p><a href='https://www.ghostpoet.pt' target='_blank'>www.ghostpoet.pt</a></p>
            </div>
        </body>
        </html>";

        $mail->clearCustomHeaders();
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        return false;
    }
}

// Adicionar um novo poema e enviar e-mail para cada mensagem adicionada
if (isset($_POST['add_poem'])) {
    $titulo_pt = trim($_POST['titulo_pt']);
    $texto_pt = trim($_POST['texto_pt']);
    $titulo_en = trim($_POST['titulo_en']);
    $texto_en = trim($_POST['texto_en']);

    if (!empty($titulo_pt) && !empty($texto_pt) && !empty($titulo_en) && !empty($texto_en)) {
        // Inserir o poema no banco de dados
        $stmt = $pdo->prepare("INSERT INTO poemario (titulo_pt, texto_pt, titulo_en, texto_en) VALUES (:titulo_pt, :texto_pt, :titulo_en, :texto_en)");
        $stmt->bindParam(':titulo_pt', $titulo_pt);
        $stmt->bindParam(':texto_pt', $texto_pt);
        $stmt->bindParam(':titulo_en', $titulo_en);
        $stmt->bindParam(':texto_en', $texto_en);
        $stmt->execute();

        // Busca os e-mails dos destinatários sem duplicados
        $stmt = $pdo->query("SELECT DISTINCT email FROM poemas_diarios");
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Envia um e-mail separado para cada usuário
        $subject = $titulo_pt;
        $message = $texto_pt;

        $emails_enviados = [];

        foreach ($usuarios as $usuario) {
            if (!in_array($usuario['email'], $emails_enviados)) {
                sendEmail($usuario['email'], $subject, $message, $titulo_pt, $texto_pt, $titulo_en, $texto_en);
                $emails_enviados[] = $usuario['email'];
            }
        }

        echo "<script>alert('E-mails enviados e poema adicionado com sucesso!');</script>";
       header("Refresh: 1; https://www.ghostpoet.pt/ficheiro/poemario.php?");

        
    }
}


// Adicionar um novo poema e enviar e-mail para cada mensagem adicionada
if (isset($_POST['add_poem'])) {
    $titulo_pt = trim($_POST['titulo_pt']);
    $texto_pt = trim($_POST['texto_pt']);
    $titulo_en = trim($_POST['titulo_en']);
    $texto_en = trim($_POST['texto_en']);

    if (!empty($titulo_pt) && !empty($texto_pt) && !empty($titulo_en) && !empty($texto_en)) {
        // Inserir o poema no banco de dados
        $stmt = $pdo->prepare("INSERT INTO poemario (titulo_pt, texto_pt, titulo_en, texto_en) VALUES (:titulo_pt, :texto_pt, :titulo_en, :texto_en)");
        $stmt->bindParam(':titulo_pt', $titulo_pt);
        $stmt->bindParam(':texto_pt', $texto_pt);
        $stmt->bindParam(':titulo_en', $titulo_en);
        $stmt->bindParam(':texto_en', $texto_en);
        $stmt->execute();

        // Busca os e-mails dos destinatários sem duplicados
        $stmt = $pdo->query("SELECT DISTINCT email FROM poemas_diarios");
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Envia um e-mail separado para cada usuário
        $subject = $titulo_pt;
        $message = $texto_pt;

        $emails_enviados = [];

        foreach ($usuarios as $usuario) {
            if (!in_array($usuario['email'], $emails_enviados)) {
                sendEmail($usuario['email'], $subject, $message, $titulo_pt);
                $emails_enviados[] = $usuario['email'];
            }
        }

        echo "<script>alert('E-mails enviados e poema adicionado com sucesso!');</script>";
    }
}


// Adicionar um novo poema e enviar e-mail para cada mensagem adicionada
if (isset($_POST['add_poem'])) {
    $titulo_pt = trim($_POST['titulo_pt']);
    $texto_pt = trim($_POST['texto_pt']);
    $titulo_en = trim($_POST['titulo_en']);
    $texto_en = trim($_POST['texto_en']);

    if (!empty($titulo_pt) && !empty($texto_pt) && !empty($titulo_en) && !empty($texto_en)) {
        $stmt = $pdo->prepare("INSERT INTO poemario (titulo_pt, texto_pt, titulo_en, texto_en) VALUES (:titulo_pt, :texto_pt, :titulo_en, :texto_en)");
        $stmt->bindParam(':titulo_pt', $titulo_pt);
        $stmt->bindParam(':texto_pt', $texto_pt);
        $stmt->bindParam(':titulo_en', $titulo_en);
        $stmt->bindParam(':texto_en', $texto_en);
        $stmt->execute();

        // Busca os e-mails dos destinatários sem duplicados
        $stmt = $pdo->query("SELECT DISTINCT email FROM poemas_diarios");
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $subject = $titulo_pt;
        $message = $texto_pt;

        $emails_enviados = [];
        foreach ($usuarios as $usuario) {
            if (!in_array($usuario['email'], $emails_enviados)) {
                sendEmail($usuario['email'], $subject, $message, $titulo_pt, $texto_pt, $titulo_en, $texto_en);
                $emails_enviados[] = $usuario['email'];
            }
        }

        echo "<script>alert('E-mails enviados e poema adicionado com sucesso!');</script>";
    }
}

// Editar um poema
if (isset($_POST['edit_poem'])) {
    $id = $_POST['id'];
    $titulo_pt = $_POST['titulo_pt'];
    $texto_pt = $_POST['texto_pt'];
    $titulo_en = $_POST['titulo_en'];
    $texto_en = $_POST['texto_en'];

    if (!empty($titulo_pt) && !empty($texto_pt) && !empty($titulo_en) && !empty($texto_en)) {
        $stmt = $pdo->prepare("UPDATE poemario SET titulo_pt = :titulo_pt, texto_pt = :texto_pt, titulo_en = :titulo_en, texto_en = :texto_en WHERE id = :id");
        $stmt->bindParam(':titulo_pt', $titulo_pt);
        $stmt->bindParam(':texto_pt', $texto_pt);
        $stmt->bindParam(':titulo_en', $titulo_en);
        $stmt->bindParam(':texto_en', $texto_en);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo "<script>alert('Poema editado com sucesso!');</script>";
    }
}

// Excluir um poema
if (isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM poemario WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
}

// Obter a lista de poemas
$stmt = $pdo->query("SELECT * FROM poemario ORDER BY id DESC");
$poemas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Poemário</title>
    <style>
        body {
            background-color: #f0f8ff;
            font-family: 'Arial', sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .btn {
            margin: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
      <a href="painel.php"><button class="btn btn-primary">Voltar ao Painel</button></a>
      <hr>
        <h4>Adicionar Poema</h4>
        <form method="POST">
            <div class="form-group">
                <label for="titulo_pt">Título em Português</label>
                <input type="text" name="titulo_pt" class="form-control"  required>
            </div>
            <div class="form-group">
                <label for="texto_pt">Texto em Português</label>
                <textarea name="texto_pt" class="form-control" rows="5"  required></textarea>
            </div>
            <div class="form-group">
                <label for="titulo_en">Título em Inglês</label>
                <input type="text" name="titulo_en" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="texto_en">Texto em Inglês</label>
                <textarea name="texto_en" class="form-control" rows="5"  required></textarea>
            </div>
            <button type="submit" name="add_poem" class="btn btn-primary">Adicionar Poema</button>
        </form>

        <h2>Poemas</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Título PT</th>
                    <th>Texto PT</th>
                    <th>Título EN</th>
                    <th>Texto EN</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($poemas as $poema): ?>
                <tr>
                    <td><?= htmlspecialchars($poema['titulo_pt']) ?></td>
                    <td><?= nl2br(htmlspecialchars($poema['texto_pt'])) ?></td>
                    <td><?= htmlspecialchars($poema['titulo_en']) ?></td>
                    <td><?= nl2br(htmlspecialchars($poema['texto_en'])) ?></td>
                    <td>
                        <a href="edit_poem.php?id=<?= $poema['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="?delete=<?= $poema['id'] ?>" class="btn btn-danger btn-sm">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
