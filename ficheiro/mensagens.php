<?php
require_once 'classes/crudMensagens.php';
require_once 'classes/validar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $mensagem = $_POST['mensagem'];

    // Tratamento dos dados
    $nome_final = verificar($nome);
    $mensagem_final = verificar($mensagem);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_final = $email;
    } else {
        echo "<p style='color:red;'>Informe um E-mail Válido</p>";
    }

    crudMensagens::create_Mensagens($nome, $email, $mensagem);
}

$mensagens = crudMensagens::exibir_mensagem();
$numeroDeMensagem = count($mensagens);

echo "<style>
    body {
        background-color:#14919B;
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    .mensagem {
        background-color: #fff;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 15px;
        padding: 15px;
    }

    .mensagem-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .mensagem-header h4 {
        margin: 0;
        color: #333;
    }

    .mensagem-corpo p {
        margin: 0;
        color: #666;
    }

    .numero-mensagem {
        background-color: #007bff;
        color: #fff;
        padding: 5px 10px;
        border-radius: 50%;
        font-size: 14px;
    }

    .btn-voltar {
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 10px 20px;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
    }
        h4{
        color:white;
        }

    .btn-voltar:hover {
        background-color: #0056b3;
    }
</style>";

echo "<h4>Número de Mensagen" . ($numeroDeMensagem === 1 ? '' : 's') . ": <span class='numero-mensagem'>{$numeroDeMensagem}</span></h4>";

foreach ($mensagens as $sms) {
    ?>
    <div class="mensagem">
        <div class="mensagem-header">
            <h4><?php echo mb_convert_case($sms['nome'], MB_CASE_TITLE); ?></h4>
        </div>
        <div class="mensagem-corpo">
            <p><?php echo $sms['mensagem']; ?></p>
        </div>
    </div>
    <?php
}
?>

<a href="painel.php" class="btn-voltar">Voltar ao Painel</a>
