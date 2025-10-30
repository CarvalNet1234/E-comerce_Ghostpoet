<?php
session_start();

// Verificar se o usuário está logado e é um administrador


// Conectar ao banco de dados
// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Definir o idioma padrão como português
$idioma = isset($_GET['idioma']) && $_GET['idioma'] === 'en' ? 'en' : 'pt';

// Obter livros
$query = $pdo->prepare("SELECT id, titulo_{$idioma} as titulo, isbn, capa_pt FROM livros");
$query->execute();
$livros = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Livros Criados</title>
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
        <h2>Livros Criados</h2>
        <!-- Seletor de Idioma -->
        <div class="mb-4">
            <a href="?idioma=pt" class="btn btn-secondary">Ver em Português</a>
            <a href="?idioma=en" class="btn btn-secondary">View in English</a>
        </div>
        <!-- Exibição dos Livros -->
        <?php foreach ($livros as $livro): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($livro['titulo']); ?></h5>
                    <p class="card-text"><strong>ISBN:</strong> <?php echo htmlspecialchars($livro['isbn']); ?></p>
                    <a href="detalhes_livro.php?id=<?php echo $livro['id']; ?>&idioma=<?php echo $idioma; ?>" class="btn btn-primary mt-3">Ver Detalhes</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
