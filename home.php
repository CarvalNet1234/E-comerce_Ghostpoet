<?php
// home.php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

echo "<h1>Bem-vindo!</h1>";
echo "<p>Você está logado.</p>";
echo "<a href='logout.php'>Sair</a>";
?>
