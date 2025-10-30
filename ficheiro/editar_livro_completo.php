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

// Obter o ID do livro da URL
$livro_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$livro_id) {
    die("ID de livro inválido.");
}

// Obter detalhes do livro
$livro_stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$livro_stmt->execute([$livro_id]);
$livro = $livro_stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}

// Processar atualização do livro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_book') {
            // Atualizar livro
            $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
            $isbn = filter_input(INPUT_POST, 'isbn', FILTER_SANITIZE_STRING);
            $capa = filter_input(INPUT_POST, 'capa', FILTER_SANITIZE_URL);

            $update_stmt = $pdo->prepare("UPDATE livros SET titulo = ?, isbn = ?, capa = ? WHERE id = ?");
            $update_stmt->execute([$titulo, $isbn, $capa, $livro_id]);

            header("Location: editar_livro_completo.php?id=$livro_id");
            exit();
        } elseif ($_POST['action'] === 'update_subtitle') {
            // Atualizar subtítulo
            $subtitulo_id = filter_input(INPUT_POST, 'subtitulo_id', FILTER_VALIDATE_INT);
            $subtitulo_texto = filter_input(INPUT_POST, 'subtitulo', FILTER_SANITIZE_STRING);

            $update_stmt = $pdo->prepare("UPDATE subtitulos SET subtitulo = ? WHERE id = ?");
            $update_stmt->execute([$subtitulo_texto, $subtitulo_id]);

            header("Location: editar_livro_completo.php?id=$livro_id");
            exit();
        } elseif ($_POST['action'] === 'update_text') {
            // Atualizar texto
            $texto_id = filter_input(INPUT_POST, 'texto_id', FILTER_VALIDATE_INT);
            $texto_conteudo = filter_input(INPUT_POST, 'conteudo', FILTER_SANITIZE_STRING);

            $update_stmt = $pdo->prepare("UPDATE textos SET conteudo = ? WHERE id = ?");
            $update_stmt->execute([$texto_conteudo, $texto_id]);

            header("Location: editar_livro_completo.php?id=$livro_id");
            exit();
        }
    }
}

// Obter subtítulos relacionados ao livro
$subtitulos_stmt = $pdo->prepare("SELECT * FROM subtitulos WHERE livro_id = ?");
$subtitulos_stmt->execute([$livro_id]);
$subtitulos = $subtitulos_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Editar Livro</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Painel de Gestão</a>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="livros_criados.php">Voltar à Lista de Livros</a>
            </li>
        </ul>
    </nav>
    <div class="container mt-4">
        <h2>Editar Livro</h2>
        <form method="post">
            <input type="hidden" name="action" value="update_book">
            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" class="form-control" value="<?php echo htmlspecialchars($livro['titulo']); ?>" required>
            </div>
            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" class="form-control" value="<?php echo htmlspecialchars($livro['isbn']); ?>" required>
            </div>
            <div class="form-group">
                <label for="capa">URL da Capa</label>
                <input type="text" id="capa" name="capa" class="form-control" value="<?php echo htmlspecialchars($livro['capa']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </form>

        <h4 class="mt-4">Subtítulos e Textos</h4>
        <?php foreach ($subtitulos as $subtitulo): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($subtitulo['subtitulo']); ?></h6>
                    
                    <!-- Formulário para editar subtítulo -->
                    <form method="post">
                        <input type="hidden" name="action" value="update_subtitle">
                        <input type="hidden" name="subtitulo_id" value="<?php echo $subtitulo['id']; ?>">
                        <div class="form-group">
                            <label for="subtitulo_<?php echo $subtitulo['id']; ?>">Subtítulo</label>
                            <input type="text" id="subtitulo_<?php echo $subtitulo['id']; ?>" name="subtitulo" class="form-control" value="<?php echo htmlspecialchars($subtitulo['subtitulo']); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-secondary btn-sm">Salvar Alterações</button>
                    </form>

                    <!-- Formulário para editar textos -->
                    <?php
                    $textos_stmt = $pdo->prepare("SELECT * FROM textos WHERE subtitulo_id = ?");
                    $textos_stmt->execute([$subtitulo['id']]);
                    $textos = $textos_stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($textos as $texto): ?>
                        <div class="mt-3">
                            <form method="post">
                                <input type="hidden" name="action" value="update_text">
                                <input type="hidden" name="texto_id" value="<?php echo $texto['id']; ?>">
                                <div class="form-group">
                                    <label for="texto_<?php echo $texto['id']; ?>">Texto</label>
                                    <textarea id="texto_<?php echo $texto['id']; ?>" name="conteudo" class="form-control" rows="3" required><?php echo htmlspecialchars($texto['conteudo']); ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-secondary btn-sm">Salvar Alterações</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
