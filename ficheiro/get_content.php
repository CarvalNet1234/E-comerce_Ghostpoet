<?php
session_start();

try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Obter ID do subtítulo da URL
$subtitulo_id = $_GET['subtitulo_id'] ?? null;
if (!$subtitulo_id) {
    die("ID do subtítulo inválido.");
}

// Obter conteúdo do subtítulo
$content_stmt = $pdo->prepare("
    SELECT t.conteudo, s.subtitulo, 
           LAG(s.id) OVER (ORDER BY s.id) AS prev_subtitulo_id,
           LEAD(s.id) OVER (ORDER BY s.id) AS next_subtitulo_id
    FROM textos t
    JOIN subtitulos s ON t.subtitulo_id = s.id
    WHERE s.id = ?
");
$content_stmt->execute([$subtitulo_id]);
$content = $content_stmt->fetch(PDO::FETCH_ASSOC);

if (!$content) {
    die("Conteúdo não encontrado.");
}

header('Content-Type: application/json');
echo json_encode($content);
?>
