<?php
// Script para criar livros de exemplo
require_once 'db_connection.php';

echo "<h2>Criando Livros de Exemplo</h2>";

try {
    // Verificar se já existem livros
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM livros");
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result['total'] > 0) {
        echo "<p style='color: orange;'>⚠️ Já existem {$result['total']} livros na base de dados</p>";
        echo "<p><a href='index.php'>Ir para Home</a></p>";
        exit();
    }
    
    // Criar livros de exemplo
    $livros_exemplo = [
        [
            'titulo_pt' => 'Poemas do Silêncio',
            'titulo_en' => 'Poems of Silence',
            'isbn' => '978-989-8652-31-01',
            'capa_pt' => 'poemas_silencio.jpg',
            'capa_en' => 'poems_silence.jpg'
        ],
        [
            'titulo_pt' => 'Versos da Madrugada',
            'titulo_en' => 'Dawn Verses',
            'isbn' => '978-989-8652-31-02',
            'capa_pt' => 'versos_madrugada.jpg',
            'capa_en' => 'dawn_verses.jpg'
        ],
        [
            'titulo_pt' => 'Reflexos da Lua',
            'titulo_en' => 'Moon Reflections',
            'isbn' => '978-989-8652-31-03',
            'capa_pt' => 'reflexos_lua.jpg',
            'capa_en' => 'moon_reflections.jpg'
        ],
        [
            'titulo_pt' => 'Ecos do Passado',
            'titulo_en' => 'Echoes of the Past',
            'isbn' => '978-989-8652-31-04',
            'capa_pt' => 'ecos_passado.jpg',
            'capa_en' => 'echoes_past.jpg'
        ],
        [
            'titulo_pt' => 'Sussurros do Vento',
            'titulo_en' => 'Wind Whispers',
            'isbn' => '978-989-8652-31-05',
            'capa_pt' => 'sussurros_vento.jpg',
            'capa_en' => 'wind_whispers.jpg'
        ],
        [
            'titulo_pt' => 'Linha do Tempo',
            'titulo_en' => 'Timeline',
            'isbn' => '978-989-8652-31-06',
            'capa_pt' => 'linha_tempo.jpg',
            'capa_en' => 'timeline.jpg'
        ]
    ];
    
    echo "<h3>Criando livros...</h3>";
    
    foreach ($livros_exemplo as $livro) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO livros (
                    titulo_pt, titulo_en, isbn, capa_pt, capa_en, data_criacao
                ) VALUES (?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $livro['titulo_pt'],
                $livro['titulo_en'],
                $livro['isbn'],
                $livro['capa_pt'],
                $livro['capa_en']
            ]);
            
            echo "<p style='color: green;'>✅ Livro criado: {$livro['titulo_pt']}</p>";
            
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Erro ao criar livro '{$livro['titulo_pt']}': " . $e->getMessage() . "</p>";
        }
    }
    
    // Verificar total criado
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM livros");
    $stmt->execute();
    $result = $stmt->fetch();
    
    echo "<hr>";
    echo "<h3>Resumo:</h3>";
    echo "<p style='color: green;'>✅ Total de livros criados: {$result['total']}</p>";
    
    // Mostrar todos os livros
    $stmt = $pdo->prepare("SELECT id, titulo_pt, titulo_en, isbn FROM livros ORDER BY id");
    $stmt->execute();
    $livros = $stmt->fetchAll();
    
    echo "<h3>Livros na Base de Dados:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Título PT</th><th>Título EN</th><th>ISBN</th></tr>";
    
    foreach ($livros as $livro) {
        echo "<tr>";
        echo "<td>{$livro['id']}</td>";
        echo "<td>{$livro['titulo_pt']}</td>";
        echo "<td>{$livro['titulo_en']}</td>";
        echo "<td>{$livro['isbn']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erro geral: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Ir para Home</a> | <a href='book-details.php'>Ver Detalhes do Livro</a></p>";
?>
