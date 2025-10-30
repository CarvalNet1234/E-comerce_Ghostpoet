<?php
session_start();

// Verificar se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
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

// Obter o ID do subtítulo e do livro da URL
$subtitulo_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$livro_id = filter_input(INPUT_GET, 'livro_id', FILTER_VALIDATE_INT);

if (!$subtitulo_id || !$livro_id) {
    die("ID de subtítulo ou livro inválido.");
}

// Preparar e executar a exclusão do subtítulo
$delete_stmt = $pdo->prepare("DELETE FROM subtitulos WHERE id = ?");
$delete_stmt->execute([$subtitulo_id]);

// Redirecionar de volta para a página de detalhes do livro após a exclusão
header("Location: detalhes_livro.php?id=" . $livro_id . "&idioma=" . (isset($_GET['idioma']) ? $_GET['idioma'] : 'pt'));
exit();
?>
