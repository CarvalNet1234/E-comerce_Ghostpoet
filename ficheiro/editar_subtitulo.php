<?php
session_start();



// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}
// Obter ID do subtítulo e livro
$subtitulo_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$livro_id = filter_input(INPUT_GET, 'livro_id', FILTER_VALIDATE_INT);
$idioma = filter_input(INPUT_GET, 'idioma', FILTER_SANITIZE_STRING);
$idioma = $idioma ? $idioma : 'pt';

// Obter subtítulo existente
$subtitulo_stmt = $pdo->prepare("SELECT * FROM subtitulos WHERE id = ?");
$subtitulo_stmt->execute([$subtitulo_id]);
$subtitulo = $subtitulo_stmt->fetch(PDO::FETCH_ASSOC);

if (!$subtitulo) {
    die("Subtítulo não encontrado.");
}

// Atualizar subtítulo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_subtitulo = filter_input(INPUT_POST, 'subtitulo', FILTER_SANITIZE_STRING);

    if ($novo_subtitulo) {
        $update_stmt = $pdo->prepare("UPDATE subtitulos SET subtitulo_{$idioma} = ? WHERE id = ?");
        $update_stmt->execute([$novo_subtitulo, $subtitulo_id]);

        header("Location: detalhes_livro.php?id=$livro_id&idioma=$idioma");
        exit();
    } else {
        echo "<div class='alert alert-danger' role='alert'>Por favor, preencha o subtítulo!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Subtítulo</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h4>Editar Subtítulo</h4>
        <form method="post">
            <div class="form-group">
                <label for="subtitulo">Subtítulo:</label>
                <input type="text" id="subtitulo" name="subtitulo" class="form-control" value="<?php echo htmlspecialchars($subtitulo['subtitulo_' . $idioma]); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
