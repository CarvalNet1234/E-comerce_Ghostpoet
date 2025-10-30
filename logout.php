<?php
session_start();

// Destruir todas as variáveis de sessão
$_SESSION = array();

// Se desejar destruir a sessão completamente, descomente a linha abaixo
session_destroy();

// Redirecionar para a página de login
header('Location: login.php');
exit();
?>

