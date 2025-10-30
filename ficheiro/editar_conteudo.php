<?php
session_start();

// Verificar se o usuário está logado e é um administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}
// Inicializar variáveis
$livro_id = '';
$subtitulo_pt = '';
$subtitulo_en = '';
$texto_pt = '';
$texto_en = '';
$subtitulo_id = null;

// Verificar se estamos editando um subtítulo existente
if (isset($_GET['subtitulo_id'])) {
    $subtitulo_id = filter_input(INPUT_GET, 'subtitulo_id', FILTER_VALIDATE_INT);

    if ($subtitulo_id) {
        // Obter dados do subtítulo e textos associados
        $stmt = $pdo->prepare("SELECT subtitulos.livro_id, subtitulos.subtitulo_pt, subtitulos.subtitulo_en, textos.conteudo_pt, textos.conteudo_en 
                               FROM subtitulos 
                               JOIN textos ON subtitulos.id = textos.subtitulo_id 
                               WHERE subtitulos.id = :subtitulo_id");
        $stmt->execute(['subtitulo_id' => $subtitulo_id]);
        $subtitulo = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($subtitulo) {
            $livro_id = $subtitulo['livro_id'];
            $subtitulo_pt = $subtitulo['subtitulo_pt'];
            $subtitulo_en = $subtitulo['subtitulo_en'];
            $texto_pt = $subtitulo['conteudo_pt'];
            $texto_en = $subtitulo['conteudo_en'];
        } else {
            echo "<div class='alert alert-danger mt-3'>Erro: Subtítulo não encontrado.</div>";
        }
    }
}

// Atualizar subtítulo e textos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $livro_id = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);
    $subtitulo_pt = filter_input(INPUT_POST, 'subtitulo_pt', FILTER_SANITIZE_STRING);
    $subtitulo_en = filter_input(INPUT_POST, 'subtitulo_en', FILTER_SANITIZE_STRING);
    $texto_pt = $_POST['texto_pt']; // Permitir HTML
    $texto_en = $_POST['texto_en']; // Permitir HTML

    if ($livro_id && $subtitulo_pt && $subtitulo_en && $texto_pt && $texto_en) {
        // Substituir quebras de linha por <p> e </p>
        $texto_pt = "<p>" . str_replace(array("\r\n", "\r", "\n"), "</p><p>", $texto_pt) . "</p>";
        $texto_en = "<p>" . str_replace(array("\r\n", "\r", "\n"), "</p><p>", $texto_en) . "</p>";

        // Atualizar subtítulo
        $stmt = $pdo->prepare("UPDATE subtitulos SET subtitulo_pt = :subtitulo_pt, subtitulo_en = :subtitulo_en, livro_id = :livro_id WHERE id = :subtitulo_id");
        $stmt->execute([
            'subtitulo_pt' => $subtitulo_pt,
            'subtitulo_en' => $subtitulo_en,
            'livro_id' => $livro_id,
            'subtitulo_id' => $subtitulo_id
        ]);

        // Atualizar textos
        $stmt = $pdo->prepare("UPDATE textos SET conteudo_pt = :conteudo_pt, conteudo_en = :conteudo_en WHERE subtitulo_id = :subtitulo_id");
        $stmt->execute([
            'conteudo_pt' => $texto_pt,
            'conteudo_en' => $texto_en,
            'subtitulo_id' => $subtitulo_id
        ]);

        header("Location: editar_conteudo.php?subtitulo_id=" . $subtitulo_id);
        exit();
    } else {
        echo "<div class='alert alert-danger mt-3'>Erro ao atualizar subtítulo e textos. Preencha todos os campos corretamente.</div>";
    }
}

// Obter livros
$stmt = $pdo->query("SELECT id, titulo_pt, titulo_en FROM livros");
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Editar Subtítulo e Texto</title>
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
        <h2>Editar Subtítulo e Texto em PT/EN</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="livro_id" class="form-label">Selecione o Livro</label>
                <select class="form-select" id="livro_id" name="livro_id" required>
                    <?php if (!empty($livros)): ?>
                        <?php foreach ($livros as $livro): ?>
                            <option value="<?php echo htmlspecialchars($livro['id']); ?>" <?php echo $livro['id'] == $livro_id ? 'selected' : ''; ?>>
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
                <input type="text" class="form-control" id="subtitulo_pt" name="subtitulo_pt" value="<?php echo htmlspecialchars($subtitulo_pt); ?>" required>
            </div>
            <div class="mb-3">
                <label for="subtitulo_en" class="form-label">Subtítulo em Inglês</label>
                <input type="text" class="form-control" id="subtitulo_en" name="subtitulo_en" value="<?php echo htmlspecialchars($subtitulo_en); ?>" required>
            </div>
            <div class="mb-3">
                <label for="texto_pt" class="form-label">Texto em Português</label>
                <textarea class="form-control" id="texto_pt" name="texto_pt" rows="6" required><?php echo htmlspecialchars($texto_pt); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="texto_en" class="form-label">Texto em Inglês</label>
                <textarea class="form-control" id="texto_en" name="texto_en" rows="6" required><?php echo htmlspecialchars($texto_en); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar Subtítulo e Textos</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
