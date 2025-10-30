<?php

class crud_livros {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Função para obter todos os livros
    public function get_all_livros() {
        $stmt = $this->pdo->prepare("SELECT * FROM livros");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Função para obter um livro pelo ID
    public function get_livro_by_id($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM livros WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Função para adicionar um livro
    public function add_livro($titulo, $isbn) {
        $stmt = $this->pdo->prepare("INSERT INTO livros (titulo, isbn) VALUES (:titulo, :isbn)");
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':isbn', $isbn);
        return $stmt->execute();
    }

    // Função para atualizar um livro
    public function update_livro($id, $titulo, $isbn) {
        $stmt = $this->pdo->prepare("UPDATE livros SET titulo = :titulo, isbn = :isbn WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':isbn', $isbn);
        return $stmt->execute();
    }

    // Função para deletar um livro
    public function delete_livro($id) {
        $stmt = $this->pdo->prepare("DELETE FROM livros WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
