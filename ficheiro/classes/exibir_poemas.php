<?php

require_once 'crud_poemas.php'; // Certifique-se de que o caminho está correto

class exibir_poemas {
    private $crud_poemas;

    public function __construct($pdo) {
        $this->crud_poemas = new crud_poemas($pdo);
    }

    // Função para exibir um poema pelo ID
    public function exibir_poema($id) {
        $poema = $this->crud_poemas->get_poema_by_id($id);
        if ($poema) {
            echo "<h2>" . htmlspecialchars($poema['titulo']) . "</h2>";
            echo "<p>" . nl2br(htmlspecialchars($poema['conteudo'])) . "</p>";
        } else {
            echo "<p>Poema não encontrado.</p>";
        }
    }

    // Função para exibir todos os poemas
    public function exibir_todos_poemas() {
        $poemas = $this->crud_poemas->get_all_poemas();
        if ($poemas) {
            foreach ($poemas as $poema) {
                echo "<h2>" . htmlspecialchars($poema['titulo']) . "</h2>";
                echo "<p>" . nl2br(htmlspecialchars($poema['conteudo'])) . "</p>";
                echo "<hr>";
            }
        } else {
            echo "<p>Nenhum poema encontrado.</p>";
        }
    }
}
?>
