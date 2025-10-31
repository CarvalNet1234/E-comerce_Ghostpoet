<?php
// Servidor de capas seguro
// Uso: serve_capa.php?p=ficheiro/capas/nome.jpg

// Lista de diretórios permitidos (relativos ao docroot deste projeto)
$allowedDirs = [
    'capas',
    'ficheiro/capas',
    'image_bookstore',
    'assets/images',
];

$p = isset($_GET['p']) ? $_GET['p'] : '';
if ($p === '') {
    http_response_code(400);
    exit('Missing parameter');
}

// Normalizar caminho e impedir directory traversal
$p = str_replace(['..', "\0"], '', $p);
$p = ltrim($p, '/');

// Verificar se o caminho pertence a um diretório permitido
$isAllowed = false;
foreach ($allowedDirs as $dir) {
    if (strpos($p, rtrim($dir, '/').'/') === 0 || $p === $dir) {
        $isAllowed = true;
        break;
    }
}

if (!$isAllowed) {
    http_response_code(403);
    exit('Forbidden');
}

// Caminho absoluto no filesystem
$absPath = __DIR__ . '/' . $p;

if (!is_file($absPath)) {
    http_response_code(404);
    exit('Not found');
}

// Detectar mime-type simples
$ext = strtolower(pathinfo($absPath, PATHINFO_EXTENSION));
$mime = 'image/jpeg';
if ($ext === 'png') $mime = 'image/png';
if ($ext === 'gif') $mime = 'image/gif';
if ($ext === 'svg') $mime = 'image/svg+xml';

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($absPath));
header('Cache-Control: public, max-age=604800'); // 7 dias
readfile($absPath);
exit;
?>


