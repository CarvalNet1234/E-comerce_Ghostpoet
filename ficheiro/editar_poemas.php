<?php
require_once 'classes/crudMensagens.php';
require_once 'classes/exibir_poemas.php';


$mensagens = crud_poemario::exibir_poemas();
$numeroDeMensagem = count($mensagens);

echo "<style>
    body {
        background-color: dodgerblue;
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
    .editar{
    text-decoration:none;
          } 


    .btn-voltar:hover {
        background-color: #0056b3;
    }

        h4{
        color:white;
}
</style>";

echo "<h4>Número de Poema" . ($numeroDeMensagem === 1 ? '' : 's') . ": <span class='numero-mensagem'>{$numeroDeMensagem}</span></h4>";

foreach ($mensagens as $sms) {
    ?>
    <div class="mensagem">
        <div class="mensagem-header">
            <h4><?php echo mb_convert_case($sms['titulo'], MB_CASE_TITLE); ?></h4>
        </div>
        <div class="mensagem-corpo">
            <p><?php echo $sms['texto']; ?></p>
        </div>
        <p><a href="painel_edit.php?id=<?php echo $sms['id'];?>" class="editar">Editar</a></p>
    </div>
    <?php
}
?>

<a href="painel.php" class="btn-voltar">Voltar ao Painel</a>
