<?php

class crud_autores {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Função para obter todos os autores
    public function get_all_autores() {
        $stmt = $this->pdo->prepare("SELECT * FROM autores");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Função para obter um autor pelo ID
    public function get_autor_by_id($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM autores WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Função para adicionar um autor
    public function add_autor($nome) {
        $stmt = $this->pdo->prepare("INSERT INTO autores (nome) VALUES (:nome)");
        $stmt->bindParam(':nome', $nome);
        return $stmt->execute();
    }

    // Função para atualizar um autor
    public function update_autor($id, $nome) {
        $stmt = $this->pdo->prepare("UPDATE autores SET nome = :nome WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nome', $nome);
        return $stmt->execute();
    }

    // Função para deletar um autor
    public function delete_autor($id) {
        $stmt = $this->pdo->prepare("DELETE FROM autores WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
