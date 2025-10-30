<?php
session_start();

// Verificar se o usuário está logado e é um administrador
if (empty($_SESSION['usuario_id']) && isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'admin') {
    // Destruir a sessão se os valores forem inválidos
    header("Location: ficheiro/adicionar_livro.php"); // Redirecionar para a página de login
}


// Conectar ao banco de dados
// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Adicionar livro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['capa'])) {
    $titulo_pt = filter_input(INPUT_POST, 'titulo_pt', FILTER_SANITIZE_STRING);
    $titulo_en = filter_input(INPUT_POST, 'titulo_en', FILTER_SANITIZE_STRING);
    $isbn = filter_input(INPUT_POST, 'isbn', FILTER_SANITIZE_STRING);
    $capa = $_FILES['capa'];

    if ($capa['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'capas/';
        $uploadFile = $uploadDir . basename($capa['name']);
        
        if (move_uploaded_file($capa['tmp_name'], $uploadFile)) {
            $stmt = $pdo->prepare("INSERT INTO livros (titulo_pt, titulo_en, isbn, capa) VALUES (:titulo_pt, :titulo_en, :isbn, :capa)");
            $stmt->execute([
                'titulo_pt' => $titulo_pt,
                'titulo_en' => $titulo_en,
                'isbn' => $isbn,
                'capa' => $uploadFile
            ]);
            echo "<div class='alert alert-success mt-3'>Livro adicionado com sucesso!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Erro ao carregar a capa do livro.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Adicionar Livro</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Painel de Gestão</a>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="painel.php">Voltar ao Painel</a>
            </li>
        </ul>
    </nav>
    <div class="container mt-4">
        <h2>Adicionar Livro</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="titulo_pt" class="form-label">Título do Livro (Português)</label>
                <input type="text" class="form-control" id="titulo_pt" name="titulo_pt" required>
            </div>
            <div class="mb-3">
                <label for="titulo_en" class="form-label">Título do Livro (Inglês)</label>
                <input type="text" class="form-control" id="titulo_en" name="titulo_en" required>
            </div>
            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="isbn" name="isbn" required>
            </div>
            <div class="mb-3">
                <label for="capa" class="form-label">Capa do Livro</label>
                <input type="file" class="form-control" id="capa" name="capa" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Adicionar Livro</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
