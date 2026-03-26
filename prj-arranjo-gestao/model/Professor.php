<?php

require_once "Usuario.php";

class Professor extends Usuario {

    private $sobrenome;
    private $telefone;
    private $conn;
    private $table = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function setSobrenome($sobrenome) {
        $this->sobrenome = $sobrenome;
    }

    public function getSobrenome() {
        return $this->sobrenome;
    }

    public function setTelefone($telefone) {
        $this->telefone = $telefone;
    }

    public function getTelefone() {
        return $this->telefone;
    }

    public function salvar() {

        $sql = "INSERT INTO " . $this->table . " 
                (nome, sobrenome, email, telefone, senha, tipo) 
                VALUES (:nome, :sobrenome, :email, :telefone, :senha, 'PROFESSOR')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":nome", $this->nome);
        $stmt->bindValue(":sobrenome", $this->sobrenome);
        $stmt->bindValue(":email", $this->email);
        $stmt->bindValue(":telefone", $this->telefone);
        $stmt->bindValue(":senha", $this->senha);

        return $stmt->execute();
    }

    public function listar() {

        $sql = "SELECT * FROM " . $this->table . " 
                WHERE tipo = 'PROFESSOR' 
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}