<?php

class crud_poemas {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Função para obter todos os poemas
    public function get_all_poemas() {
        $stmt = $this->pdo->prepare("SELECT * FROM poemas");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Função para obter um poema pelo ID
    public function get_poema_by_id($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM poemas WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Função para adicionar um poema
    public function add_poema($titulo, $conteudo) {
        $stmt = $this->pdo->prepare("INSERT INTO poemas (titulo, conteudo) VALUES (:titulo, :conteudo)");
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':conteudo', $conteudo);
        return $stmt->execute();
    }

    // Função para atualizar um poema
    public function update_poema($id, $titulo, $conteudo) {
        $stmt = $this->pdo->prepare("UPDATE poemas SET titulo = :titulo, conteudo = :conteudo WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':conteudo', $conteudo);
        return $stmt->execute();
    }

    // Função para deletar um poema
    public function delete_poema($id) {
        $stmt = $this->pdo->prepare("DELETE FROM poemas WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
