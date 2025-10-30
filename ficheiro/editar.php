<?php
include "./classes/crudPosts.php";

// Verifica se os dados do formulário foram submetidos
if(isset($_POST['actualizar']) && isset($_POST['areaPost']) && isset($_POST['titulo']) && isset($_POST['descricao']) && isset($_POST['id'])) {
    // Obtém o ID da postagem do formulário
    $id = $_POST['id'];
    // Obtém os dados do formulário
    $areaPost = filter_input(INPUT_POST, 'areaPost', FILTER_SANITIZE_STRING);
    $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
    $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_STRING);
    
    // Chama a função para atualizar os posts
    Posts::updatePosts($areaPost, $titulo, $descricao, $id); 
}

// Recupera os dados do post pelo ID
if(isset($_GET['id'])) {
    // Obtém o ID mascarado da URL
    $id_mascarado = $_GET['id'];
    // Decodifica o ID mascarado
    $id = base64_decode(urldecode($id_mascarado));
    // Obtém os dados do post pelo ID decodificado
    $post = Posts::visualizarPorID($id);
    // Verifica se a consulta retornou resultados
    if($post) {
        // Salva os valores do post em variáveis
        $areaPostAnterior = $post[0]['areaPost'];
        $tituloAnterior = $post[0]['titulo'];
        $descricaoAnterior = $post[0]['descricao'];
    } else {
        // Se não houver post correspondente, redireciona para outra página ou mostra uma mensagem de erro
        // header('Location: pagina_de_erro.php');
        // exit();
        echo "Post não encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Editar Postagem</title>
</head>
<body>
    
    <!-- MENU -->
     
    <!-- MENU -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary rounded" aria-label="Thirteenth navbar example" >
        <div class="container-fluid bg bg-black " >
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample11" aria-controls="navbarsExample11" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse d-lg-flex" id="navbarsExample11">
                <a class="navbar-brand col-lg-3 me-0" href="index.php"> </a>
                 
                <ul class="navbar-nav col-lg-6 justify-content-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php" style="color: white;">MARGINAL</a>
                    </li>
               
            </div>
        </div>
    </nav>


    <h5 style="color:blue; text-align:center;">Administrador</h5>
    <form enctype="multipart/form-data" action="" method="post">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-12">
                    <select class="form-select mb-1" aria-label="Default select example" name="areaPost">
                       
                        <option value="Central">Tela Central</option>
                        <option value="Festas">Festas</option>
                        <option value="Galeria">Galeria</option>
                        <option value="Sorteios">Sorteios</option>
                        <option value="Parceiros">Parceiros</option>
                   
                    </select> 

                    <div class="mb-3">
                        <input type="text" class="form-control" name="titulo" id="exampleFormControlInput1" placeholder="Título" value="<?php if(isset($tituloAnterior)) echo $tituloAnterior; ?>">
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="descricao" id="exampleFormControlTextarea1" rows="3" placeholder="Descrição"><?php if(isset($descricaoAnterior)) echo $descricaoAnterior; ?></textarea>
                    </div>

                    <div class="custom-file mb-3 float-start">
                        <input type="file" name="arquivo" class="custom-file-input" id="customFile">
                        <label class="custom-file-label" for="customFile">Escolher arquivo</label>
                    </div>
                </div>
            </div>
            
            <!-- Campo oculto para enviar o ID junto com o formulário -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button class="btn btn-primary float-end" type="submit" name="actualizar">Atualizar</button>
            <button class="btn btn-primary float-end mx-2 " type="submit" name="#" ><a href="painel.php" style="color:white; text-decoration:none;">Painel</a></button>
        </div>
    </form>
    <br>

    <!-- JavaScript -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
