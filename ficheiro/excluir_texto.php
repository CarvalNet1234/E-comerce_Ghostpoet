<?php
session_start();

// Verificar se o usuário está logado e é um administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost', 'u548182303_Ghostpoet', 'Ghostpoet2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Obter o ID do texto, subtítulo e livro da URL
$texto_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$subtitulo_id = filter_input(INPUT_GET, 'subtitulo_id', FILTER_VALIDATE_INT);
$livro_id = filter_input(INPUT_GET, 'livro_id', FILTER_VALIDATE_INT);
$idioma = filter_input(INPUT_GET, 'idioma', FILTER_SANITIZE_STRING);
$idioma = $idioma ? $idioma : 'pt';

// Verificar se o ID do texto é válido
if (!$texto_id || !$subtitulo_id || !$livro_id) {
    die("ID inválido.");
}

// Excluir o conteúdo do texto no idioma selecionado
$campo_conteudo = $idioma === 'en' ? 'conteudo_en' : 'conteudo_pt';
$update_texto_stmt = $pdo->prepare("UPDATE textos SET $campo_conteudo = '' WHERE id = ?");
$update_texto_stmt->execute([$texto_id]);

// Redirecionar de volta para a página de detalhes do livro
header("Location: detalhes_livro.php?id=$livro_id&idioma=$idioma");
exit();
?>
