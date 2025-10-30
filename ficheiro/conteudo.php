<?php
session_start();
// Verificar se o usuário está logado e é um administrador
if (empty($_SESSION['usuario_id']) && isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'admin') {
    // Destruir a sessão se os valores forem inválidos
    header("Location: ../adicionar_livro.php"); // Redirecionar para a página de login
}

// Conectar ao banco de dados
// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Adicionar subtítulo e texto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $livro_id = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);
    $subtitulo_pt = filter_input(INPUT_POST, 'subtitulo_pt', FILTER_SANITIZE_STRING);
    $subtitulo_en = filter_input(INPUT_POST, 'subtitulo_en', FILTER_SANITIZE_STRING);
    $texto_pt = $_POST['texto_pt']; // Não sanitizar aqui, pois queremos permitir HTML
    $texto_en = $_POST['texto_en']; // Não sanitizar aqui, pois queremos permitir HTML

    if ($livro_id && $subtitulo_pt && $subtitulo_en && $texto_pt && $texto_en) {
        // Substituir quebras de linha por <p> e </p>
        $texto_pt = "<p>" . str_replace(array("\r\n", "\r", "\n"), "</p><p>", $texto_pt) . "</p>";
        $texto_en = "<p>" . str_replace(array("\r\n", "\r", "\n"), "</p><p>", $texto_en) . "</p>";

        // Inserir subtítulo
        $stmt = $pdo->prepare("INSERT INTO subtitulos (subtitulo_pt, subtitulo_en, livro_id) VALUES (:subtitulo_pt, :subtitulo_en, :livro_id)");
        $stmt->execute([
            'subtitulo_pt' => $subtitulo_pt,
            'subtitulo_en' => $subtitulo_en,
            'livro_id' => $livro_id
        ]);

        $subtitulo_id = $pdo->lastInsertId();

        // Inserir textos
        $stmt = $pdo->prepare("INSERT INTO textos (conteudo_pt, conteudo_en, subtitulo_id) VALUES (:conteudo_pt, :conteudo_en, :subtitulo_id)");
        $stmt->execute([
            'conteudo_pt' => $texto_pt,
            'conteudo_en' => $texto_en,
            'subtitulo_id' => $subtitulo_id
        ]);

        echo "<div class='alert alert-success mt-3'>Subtítulo e textos em ambos os idiomas adicionados com sucesso!</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Erro ao adicionar subtítulo e textos. Certifique-se de que todos os campos estão preenchidos corretamente.</div>";
    }
}

// Obter livros
try {
    $stmt = $pdo->query("SELECT id, titulo_pt, titulo_en FROM livros");
    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao consultar a tabela livros: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Adicionar Subtítulo e Texto</title>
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
        <h2>Adicionar Subtítulo e Texto em PT/EN</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="livro_id" class="form-label">Selecione o Livro</label>
                <select class="form-select" id="livro_id" name="livro_id" required>
                    <?php if (!empty($livros)): ?>
                        <?php foreach ($livros as $livro): ?>
                            <option value="<?php echo htmlspecialchars($livro['id']); ?>">
                                <?php echo htmlspecialchars($livro['titulo_pt']) . ' / ' . htmlspecialchars($livro['titulo_en']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Nenhum livro disponível</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="subtitulo_pt" class="form-label">Subtítulo em Português</label>
                <input type="text" class="form-control" id="subtitulo_pt" name="subtitulo_pt" required>
            </div>
            <div class="mb-3">
                <label for="subtitulo_en" class="form-label">Subtítulo em Inglês</label>
                <input type="text" class="form-control" id="subtitulo_en" name="subtitulo_en" required>
            </div>
            <div class="mb-3">
                <label for="texto_pt" class="form-label">Texto em Português</label>
                <textarea class="form-control" id="texto_pt" name="texto_pt" rows="6" required></textarea>
            </div>
            <div class="mb-3">
                <label for="texto_en" class="form-label">Texto em Inglês</label>
                <textarea class="form-control" id="texto_en" name="texto_en" rows="6" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Adicionar Subtítulo e Textos</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
