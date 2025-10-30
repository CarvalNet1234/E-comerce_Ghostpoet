<?php
session_start();

// Conectar ao banco de dados
try {
   	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Obter ID do livro da URL
$id = $_GET['referencia_livro'] ?? null;
if (!$id) {
    die("ID de livro inválido.");
}

// Obter detalhes do livro
$livro_stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$livro_stmt->execute([$id]);
$livro = $livro_stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}

// Função para obter subtítulos do livro
function consultar_subtitulos($pdo, $id) {
    $stmt = $pdo->prepare("SELECT id, subtitulo FROM subtitulos WHERE livro_id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Adicionar mensagem de depuração
    if (empty($result)) {
        error_log("Nenhum subtítulo encontrado para o livro com ID: $id");
    }
    
    return $result;
}

// Obter subtítulos
$subtitulos = consultar_subtitulos($pdo, $id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($livro['titulo'] ?? 'Livro'); ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h4 {
            color: #007bff;
            font-size: 1.5em;
        }
        .book-page {
            margin: 40px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            font-size: 1.2em;
        }
        .menu-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .menu-bar a {
            color: #007bff;
            font-weight: bold;
            text-decoration: none;
        }
        .menu-bar a:hover {
            text-decoration: underline;
        }
        p {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<div class="container mt-5" id="title-page">
    <div class="menu-bar">
        <a href="javascript:history.back()">Voltar</a>
        <a href="#">Selecionar Idioma</a>
    </div>

    <h4><?php echo htmlspecialchars($livro['titulo'] ?? 'Título do Livro'); ?></h4>
    <?php if (isset($subtitulos) && is_array($subtitulos) && !empty($subtitulos)) : ?>
        <ul id="chapter-list" class="list-group">
            <?php foreach ($subtitulos as $subtitulo) : ?>
                <li class="list-group-item">
                    <a href="#" onclick="showContent(<?php echo $subtitulo['id']; ?>); return false;"><?php echo htmlspecialchars($subtitulo['subtitulo']); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p>Nenhum subtítulo encontrado para este livro.</p>
    <?php endif; ?>
</div>

<div class="container mt-5 content-container" id="content-page" style="display:none;">
    <h4 id="chapter-title"></h4>
    <div class="book-page" id="book-content"></div>
    <nav aria-label="Page navigation">
        <ul class="pagination">
            <li class="page-item">
                <a class="page-link" href="#" id="prev-page" onclick="if (prevSubtituloId) showContent(prevSubtituloId); return false;">Previous</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="#" id="next-page" onclick="if (nextSubtituloId) showContent(nextSubtituloId); return false;">Next</a>
            </li>
        </ul>
    </nav>
    <button class="btn btn-primary mt-3" onclick="showTitlePage()">Voltar aos Títulos</button>
</div>

<script>
    let subtituloId = null;
    let prevSubtituloId = null;
    let nextSubtituloId = null;

    function showContent(subtitulo_id) {
        subtituloId = subtitulo_id;
        fetch(`get_content.php?subtitulo_id=${subtitulo_id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('chapter-title').innerText = data.subtitulo;
                document.getElementById('book-content').innerHTML = data.conteudo.replace(/\n/g, '<br>');
                prevSubtituloId = data.prev_subtitulo_id;
                nextSubtituloId = data.next_subtitulo_id;
                document.getElementById('title-page').style.display = 'none';
                document.getElementById('content-page').style.display = 'block';
                updatePagination();
            })
            .catch(error => console.error('Erro ao carregar o conteúdo:', error));
    }

    function showTitlePage() {
        document.getElementById('content-page').style.display = 'none';
        document.getElementById('title-page').style.display = 'block';
    }

    function updatePagination() {
        document.getElementById('prev-page').style.display = (prevSubtituloId !== null) ? 'inline' : 'none';
        document.getElementById('next-page').style.display = (nextSubtituloId !== null) ? 'inline' : 'none';
    }
</script>

</body>
</html>
