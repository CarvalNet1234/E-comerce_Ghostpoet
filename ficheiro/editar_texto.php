<?php
session_start();

// Verificar se o idioma foi passado na URL (somente 'en' ou 'pt')
$idioma = filter_input(INPUT_GET, 'idioma', FILTER_SANITIZE_STRING);
if (!$idioma) {
    // Caso o idioma não esteja na URL, verifica na sessão. Se também não estiver, define o padrão como 'pt'
    $idioma = isset($_SESSION['idioma']) ? $_SESSION['idioma'] : 'pt';
} else {
    // Atualiza o idioma na sessão caso ele tenha sido passado na URL
    $_SESSION['idioma'] = $idioma;
}

// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Obter o ID do texto da URL
$texto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$texto_id) {
    die("ID de texto inválido.");
}

// Obter detalhes do texto
$texto_stmt = $pdo->prepare("SELECT * FROM textos WHERE id = ?");
$texto_stmt->execute([$texto_id]);
$texto = $texto_stmt->fetch(PDO::FETCH_ASSOC);

if (!$texto) {
    die("Texto não encontrado.");
}

// Verifique se os campos estão no array de texto
if (!isset($texto['conteudo_pt']) || !isset($texto['conteudo_en'])) {
    die("Campos de conteúdo não encontrados no banco de dados.");
}

// Obter detalhes do subtítulo associado ao texto
$subtitulo_id = $texto['subtitulo_id'];
$subtitulo_stmt = $pdo->prepare("SELECT * FROM subtitulos WHERE id = ?");
$subtitulo_stmt->execute([$subtitulo_id]);
$subtitulo = $subtitulo_stmt->fetch(PDO::FETCH_ASSOC);

if (!$subtitulo) {
    die("Subtítulo não encontrado.");
}

// Obter o ID do livro associado ao subtítulo
$livro_id = $subtitulo['livro_id'];

// Processar a edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_conteudo_pt = $_POST['conteudo_pt']; // Preservar espaços e quebras de linha
    $novo_conteudo_en = $_POST['conteudo_en'];

    if ($novo_conteudo_pt !== '' && $novo_conteudo_en !== '') {
        // Atualizar texto
        $update_texto_stmt = $pdo->prepare("UPDATE textos SET conteudo_pt = ?, conteudo_en = ? WHERE id = ?");
        $update_texto_stmt->execute([$novo_conteudo_pt, $novo_conteudo_en, $texto_id]);

        // Redirecionar de volta para a página do livro
        header("Location: detalhes_livro.php?id=" . htmlspecialchars($livro_id) . "&idioma=" . $idioma);
        exit();
    } else {
        $erro = "O conteúdo não pode estar vazio.";
    }
}

?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Editar Texto</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Painel de Gestão</a>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="detalhes_livro.php?id=<?php echo htmlspecialchars($livro_id); ?>&idioma=<?php echo $idioma; ?>">Voltar ao Livro</a>
            </li>
        </ul>
    </nav>
    <div class="container mt-4">
        <h2>Editar Texto</h2>
        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="form-group">
                <label for="conteudo_pt">Texto em Português:</label>
                <textarea id="conteudo_pt" name="conteudo_pt" class="form-control" rows="5"><?php echo isset($texto['conteudo_pt']) ? htmlspecialchars($texto['conteudo_pt']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="conteudo_en">Texto em Inglês:</label>
                <textarea id="conteudo_en" name="conteudo_en" class="form-control" rows="5"><?php echo isset($texto['conteudo_en']) ? htmlspecialchars($texto['conteudo_en']) : ''; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Salvar</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
