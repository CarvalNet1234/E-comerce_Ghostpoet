<?php
session_start(); // Inicia a sessão

// Verifique se o usuário está logado
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    // Redirecione para a página de login se não estiver logado
    header('Location: login.php'); // Altere para o caminho correto da sua página de login
    exit(); // Encerra a execução do script após o redirecionamento
} else {
    // Se o usuário está logado, redirecione para a página de formas de pagamento
    header('Location: formas_pagamento.php?plano=GhostPremium');
    exit(); // Encerra a execução do script para garantir que o redirecionamento ocorra corretamente
}

// Aqui você pode adicionar qualquer outra lógica que deseje para usuários logados, mas ela não será alcançada devido ao redirecionamento
?>
