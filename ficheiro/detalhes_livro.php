<?php
session_start();

try {
    // Conexão com o banco de dados (Certifique-se de que o banco está configurado para UTF-8)
  	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8'");  // Assegura que a conexão utilize UTF-8
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Erro ao acessar o banco de dados: " . $e->getMessage() . "</div>");
}

// Validar ID do livro fornecido via GET
$livro_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$livro_id) {
    die("<div class='alert alert-danger'>Parâmetro ID ausente ou inválido.</div>");
}

// Validar idioma fornecido via GET (padrão: 'pt')
$idioma = filter_input(INPUT_GET, 'idioma', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: 'pt';
if (!in_array($idioma, ['pt', 'en'])) {
    die("<div class='alert alert-danger'>Idioma inválido fornecido.</div>");
}

// Buscar dados do livro no banco
$livro_stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$livro_stmt->execute([$livro_id]);
$livro = $livro_stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("<div class='alert alert-danger'>Livro não encontrado para o ID " . htmlspecialchars($livro_id, ENT_QUOTES, 'UTF-8') . ".</div>");
}

// Buscar subtítulos relacionados ao livro
$subtitulos_stmt = $pdo->prepare("SELECT * FROM subtitulos WHERE livro_id = ?");
$subtitulos_stmt->execute([$livro_id]);
$subtitulos = $subtitulos_stmt->fetchAll(PDO::FETCH_ASSOC);

// Processar formulário de atualização de livro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $novo_isbn = filter_input(INPUT_POST, 'isbn', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $nova_capa = '';

    // Verificar upload de uma nova capa
    if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
        $arquivo_temp = $_FILES['capa']['tmp_name'];
        $extensao = strtolower(pathinfo($_FILES['capa']['name'], PATHINFO_EXTENSION));
        $novo_nome = 'capa_' . uniqid() . '.' . $extensao;
        $caminho_destino = "../capas/$novo_nome";

        // Criar o diretório, caso não exista
        if (!is_dir('ficheiro/capas')) {
            mkdir('../capas', 0755, true);
        }

        // Tentar mover o arquivo para o diretório de destino
        if (move_uploaded_file($arquivo_temp, $caminho_destino)) {
            $nova_capa = $caminho_destino;
        } else {
            error_log("Erro no upload: Temp -> $arquivo_temp | Destino -> $caminho_destino");
            echo "<div class='alert alert-danger'>Erro ao fazer upload da imagem!</div>";
        }
    } else {
        $nova_capa = $livro['capa']; // Mantém a capa existente
    }

    // Atualizar detalhes do livro se todos os campos forem preenchidos
    if ($novo_titulo && $novo_isbn) {
        $campo_titulo = $idioma === 'en' ? 'titulo_en' : 'titulo_pt';
        $update_stmt = $pdo->prepare("UPDATE livros SET $campo_titulo = ?, isbn = ?, capa = ? WHERE id = ?");
        $update_stmt->execute([$novo_titulo, $novo_isbn, $nova_capa, $livro_id]);

        // Atualizar os dados locais do livro
        $livro[$campo_titulo] = $novo_titulo;
        $livro['isbn'] = $novo_isbn;
        $livro['capa'] = $nova_capa;

        echo "<div class='alert alert-success'>Detalhes do livro atualizados com sucesso!</div>";
    } else {
        echo "<div class='alert alert-danger'>Por favor, preencha todos os campos!</div>";
    }
}

// Função para exibir conteúdo formatado
function exibirConteudo($conteudo) {
    $conteudo = htmlspecialchars_decode($conteudo, ENT_QUOTES); // Garante a exibição de caracteres especiais
    $conteudo = preg_replace('/\n+/', '</p><p>', $conteudo);
    $conteudo = '<p>' . trim($conteudo) . '</p>';
    return $conteudo;
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Detalhes do Livro</title>
    <style>
        .action-links a {
            margin-right: 10px;
            text-decoration: none;
        }
        .action-links a.edit {
            color: #ffc107;
        }
        .action-links a.delete {
            color: #dc3545;
        }
        .action-links a:hover {
            text-decoration: underline;
        }
        p {
            margin-bottom: 0.2rem;
        }
    </style>
    <script>
        function confirmarExclusao() {
            return confirm('Você tem certeza de que deseja excluir este subtítulo e todos os textos associados?');
        }
    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Painel de Gestão</a>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="livros_criados.php?idioma=<?php echo htmlspecialchars($idioma); ?>">Voltar à Lista de Livros</a>
            </li>
        </ul>
    </nav>
    <div class="container mt-4 " style="background-color:dodgerblue; color:white;">
        <h2><?php echo htmlspecialchars($livro['titulo_' . ($idioma === 'en' ? 'en' : 'pt')]); ?></h2>
        <p><strong>ISBN:</strong> <?php echo htmlspecialchars($livro['isbn']); ?></p>
        <p><strong>Capa:</strong></p>
       

        <div class="mt-4">
            <h4>Editar Livro</h4>
            <form method="post"  enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">Título:</label>
                    <input type="text" id="titulo" name="titulo" class="form-control" value="<?php echo htmlspecialchars($livro['titulo_' . ($idioma === 'en' ? 'en' : 'pt')]); ?>" required>
                </div>
                <div class="form-group">
                    <label for="isbn">ISBN:</label>
                    <input type="text" id="isbn" name="isbn" class="form-control" value="<?php echo htmlspecialchars($livro['isbn']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="capa">Nova Capa:</label>
                    <input type="file" id="capa" name="capa" class="form-control-file">
                    <input type="hidden" name="capa_atual" value="<?php echo htmlspecialchars($livro['capa']); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Atualizar</button>
            </form>
        </div>
        <hr>

        <h4 class="mt-4">Subtítulos e Textos</h4>
        <?php foreach ($subtitulos as $subtitulo): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 ">
                        <?php 
                          
                             
                        echo htmlspecialchars(mb_convert_case($subtitulo['subtitulo_' . ($idioma === 'en' ? 'en' : 'pt')], MB_CASE_UPPER, "UTF-8"));
 

                          ?>

                         

                        <div class="action-links float-right">
                            <a href="editar_subtitulo.php?id=<?php echo $subtitulo['id']; ?>&livro_id=<?php echo $livro_id; ?>&idioma=<?php echo htmlspecialchars($idioma); ?>" class="edit">Editar</a>
                            <a href="excluir_subtitulo.php?id=<?php echo $subtitulo['id']; ?>&livro_id=<?php echo $livro_id; ?>&idioma=<?php echo htmlspecialchars($idioma); ?>" class="delete" onclick="return confirmarExclusao();">Excluir Subtitulo e Texto</a>
                        </div>
                    </h6>
                    <?php
                    $textos_stmt = $pdo->prepare("SELECT * FROM textos WHERE subtitulo_id = ?");
                    $textos_stmt->execute([$subtitulo['id']]);
                    $textos = $textos_stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($textos as $texto):
                    ?>
                        <div class="mb-3">
                            <h6 class="mb-2"> <?php echo htmlspecialchars($texto['pagina']); ?></h6>
                            <p><?php echo exibirConteudo($texto['conteudo_' . ($idioma === 'en' ? 'en' : 'pt')]); ?></p>
                            <div class="action-links">
                                <a href="editar_texto.php?id=<?php echo $texto['id']; ?>&subtitulo_id=<?php echo $subtitulo['id']; ?>&livro_id=<?php echo $livro_id; ?>&idioma=<?php echo htmlspecialchars($idioma); ?>" class="edit">Editar o Texto</a>
                            </div>
                           
                        </div>
                    <?php endforeach; ?>
                     <p style="text-align:center;"><?php echo "Pág. ". $subtitulo['id'];  ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
