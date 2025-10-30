<?php

class crud_usuarios {

    // Função para obter um usuário pelo e-mail
    public static function get_usuario_by_email($email) {
        $conn = new PDO('mysql:host=localhost;dbname=u548182303_Ghost', 'u548182303_Ghostpoet', 'Ghostpoet2002.');
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    

    

    // Função para criar um usuário com senha hash
    public static function create_usuario($nome, $email, $senha) {
        $senha_hash = password_hash($senha, PASSWORD_BCRYPT);
        $conn = new PDO('mysql:host=localhost;dbname=u548182303_Ghost', 'u548182303_Ghostpoet', 'Ghostpoet2002.');
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha_hash, paginas_lidas, assinatura_ativa, criado_em) VALUES (:nome, :email, :senha_hash, 0, 0, NOW())");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha_hash', $senha_hash);
        return $stmt->execute();
    }
    
}

?>
