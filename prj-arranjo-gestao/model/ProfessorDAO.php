<?php

class ProfessorDAO {

    private $conn;
    private $table = "professores";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function salvar($nome, $sobrenome, $telefone, $usuarioId) {
        $sql = "INSERT INTO " . $this->table . " 
                (nome, sobrenome, telefone, usuario_id)
                VALUES (:nome, :sobrenome, :telefone, :usuario_id)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":nome", $nome);
        $stmt->bindValue(":sobrenome", $sobrenome);
        $stmt->bindValue(":telefone", $telefone);
        $stmt->bindValue(":usuario_id", $usuarioId);

        return $stmt->execute();
    }

    public function listar() {
        $sql = "SELECT p.id, p.nome, p.sobrenome, p.telefone, u.email
                FROM professores p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                ORDER BY p.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {

    $sql = "SELECT p.id, p.nome, p.sobrenome, p.telefone, u.email, p.usuario_id
            FROM professores p
            INNER JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $sobrenome, $telefone) {

    $sql = "UPDATE professores
            SET nome = :nome,
                sobrenome = :sobrenome,
                telefone = :telefone
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":sobrenome", $sobrenome);
    $stmt->bindValue(":telefone", $telefone);
    $stmt->bindValue(":id", $id);

    return $stmt->execute();
    }

    public function excluir($id) {

    $sql = "DELETE FROM professores WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":id", $id);

    return $stmt->execute();
    }

    public function buscarPorUsuarioId($usuarioId) {

    $sql = "SELECT * FROM professores WHERE usuario_id = :usuario_id LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":usuario_id", $usuarioId);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}