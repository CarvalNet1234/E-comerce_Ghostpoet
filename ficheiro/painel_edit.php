<?php
session_start();

if (isset($_POST['titulo']) && isset($_POST['texto']) && isset($_GET['id'])) {
    require_once './classes/exibir_poemas.php';
    
    // Sanitizando os inputs
    $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
    $texto =$_POST['texto'];
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

    // Validando inputs
    if (!empty($titulo) && !empty($texto) && !empty($id)) {
        $validar = crud_poemario::editar_poema($titulo, $texto, $id);
        
        if ($validar) {
            echo "Atualização realizada com sucesso.";
        } else {
            echo "!!";
        }
    } else {
        echo "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Ghostpoet</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #343a40 !important;
        }

        .navbar-brand, .nav-link {
            color: #fff !important;
        }

        .container {
            padding-top: 12px;
        }

        .form-control {
            margin-bottom: 15px;
        }

        .btn-publicar {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-publicar:hover {
            background-color: #0056b3;
        }

        .btn-mensagens {
            background-color: #6c757d;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-mensagens:hover {
            background-color: #495057;
        }

        th, td {
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- MENU -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Ghostpoet</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php 
                    if (isset($_SESSION['admin'])) {
                        $admin = $_SESSION['admin'];
                        foreach ($admin as $adminn) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php"><?php echo $adminn['email']; ?></a>
                        </li>
                    <?php
                        }
                    }
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Terminar Sessão</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <form method="POST" action="painel_edit.php?id=<?php echo $_GET['id']; ?>" enctype="multipart/form-data">
            <?php 
            require_once 'classes/exibir_poemas.php';
            
            if (isset($_GET['id'])) {
                $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
                $editar = crud_poemario::exibir_poemas_id($id);
                
                if ($editar) {
                    foreach ($editar as $visualizar) {
            ?>
            <div class="row">
                <div class="col-lg-6">
                    <input type="text" class="form-control" name="titulo" value="<?php echo htmlspecialchars($visualizar['titulo']); ?>" placeholder="Título">
                    <textarea class="form-control" name="texto" rows="3" placeholder="Texto"><?php echo htmlspecialchars($visualizar['texto']); ?></textarea>
            <?php 
                    }
                } else {
                    echo "<p>Erro ao carregar o poema.</p>";
                }
            }
            ?>
                    <button class="btn btn-publicar float-end" type="submit">Publicar</button>
                    <a href="editar_poemas.php" class="btn btn-mensagens">Publicações</a>
                    <a href="mensagens.php" class="btn btn-mensagens">Mensagens</a>
                </div>
            </div>
        </form>
    </div>

    <!-- JavaScript -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
