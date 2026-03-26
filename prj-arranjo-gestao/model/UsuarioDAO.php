<?php

class UsuarioDAO {

    private $conn;
    private $table = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function salvar($email, $senha, $tipo) {
        $sql = "INSERT INTO " . $this->table . " (email, senha, tipo)
                VALUES (:email, :senha, :tipo)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->bindValue(":senha", $senha);
        $stmt->bindValue(":tipo", $tipo);

        $stmt->execute();

        return $this->conn->lastInsertId();
    }

    public function login($email, $senha) {
        $sql = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($senha, $usuario['senha'])) {
                return $usuario;
            }
        }

        return false;
    }

    public function atualizarEmail($id, $email) {

    $sql = "UPDATE usuarios
            SET email = :email
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":id", $id);

    return $stmt->execute();
    }

    public function excluir($id) {

    $sql = "DELETE FROM usuarios WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":id", $id);

    return $stmt->execute();
    }
    
}