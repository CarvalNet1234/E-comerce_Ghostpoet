<?php
session_start();
require '../vendor/autoload.php';
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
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

        echo "<script>alert('Poema editado com sucesso!'); window.location.href = 'poemario.php';</script>";
    }
}

// Obter o poema para editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM poemario WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $poema = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Editar Poema</title>
</head>
<body>
    <div class="container">
        <h2>Editar Poema</h2>
        <form method="POST">
            <div class="form-group">
                <input type="hidden" name="id" value="<?= $poema['id'] ?>">
                <label for="titulo_pt">Título em Português</label>
                <input type="text" name="titulo_pt" class="form-control" value="<?= htmlspecialchars($poema['titulo_pt']) ?>" required>
            </div>
            <div class="form-group">
                <label for="texto_pt">Texto em Português</label>
                <textarea name="texto_pt" class="form-control" rows="5" required><?= htmlspecialchars($poema['texto_pt']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="titulo_en">Título em Inglês</label>
                <input type="text" name="titulo_en" class="form-control" value="<?= htmlspecialchars($poema['titulo_en']) ?>" required>
            </div>
            <div class="form-group">
                <label for="texto_en">Texto em Inglês</label>
                <textarea name="texto_en" class="form-control" rows="5" required><?= htmlspecialchars($poema['texto_en']) ?></textarea>
            </div>
            <button type="submit" name="edit_poem" class="btn btn-primary">Salvar Alterações</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
