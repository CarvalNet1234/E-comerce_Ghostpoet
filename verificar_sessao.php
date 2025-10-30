<?php
session_start();

// Verifica se o usuário está logado
if (isset($_SESSION['usuario_id'])) 
{
    header("Location: payment/checkout.php?");
    exit;
} else 
{
    // Usuário não está logado, redireciona para a página de login
    header("Location: login.php");
    exit;
}
