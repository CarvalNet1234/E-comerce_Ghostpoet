<?php
// Estabelecer conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "u548182303_Ghost";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Obter o e-mail enviado via POST e sanitizar
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

// Validar se o e-mail tem o formato correto
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Endereço de e-mail inválido.");
}

// Verificar se o e-mail já existe na tabela
$sql = "SELECT * FROM poemas_diarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Se o e-mail já existir, não adicionar
if ($result->num_rows > 0) {
    echo "Este e-mail já está registrado.";
} else {
    // Inserir o novo e-mail
    $sql = "INSERT INTO poemas_diarios(email) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    if ($stmt->execute()) {
        echo "Obrigado por se inscrever!";
    } else {
        echo "Erro ao registrar o e-mail.";
    }
}

$stmt->close();
$conn->close();
?>
