<?php

require_once "Aluno.php";

class AlunoDAO {

    private $conn;
    private $table = "alunos";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function salvar(Aluno $aluno) {

        $sql = "INSERT INTO " . $this->table . "
                (nome_completo, cpf, data_nascimento, email, telefone, status, nivel_vocal, aulas_contratadas, valor_mensalidade, observacao, professor_id)
                VALUES
                (:nome_completo, :cpf, :data_nascimento, :email, :telefone, :status, :nivel_vocal, :aulas_contratadas, :valor_mensalidade, :observacao, :professor_id)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(":nome_completo", $aluno->getNomeCompleto());
        $stmt->bindValue(":cpf", $aluno->getCpf());
        $stmt->bindValue(":data_nascimento", $aluno->getDataNascimento());
        $stmt->bindValue(":email", $aluno->getEmail());
        $stmt->bindValue(":telefone", $aluno->getTelefone());
        $stmt->bindValue(":status", $aluno->getStatus());
        $stmt->bindValue(":nivel_vocal", $aluno->getNivelVocal());
        $stmt->bindValue(":aulas_contratadas", $aluno->getAulasContratadas());
        $stmt->bindValue(":valor_mensalidade", $aluno->getValorMensalidade());
        $stmt->bindValue(":observacao", $aluno->getObservacao());
        $stmt->bindValue(":professor_id", $aluno->getProfessorId());

        return $stmt->execute();
    }

    public function listarPorProfessor($professorId) {

    $sql = "SELECT * FROM " . $this->table . " 
            WHERE professor_id = :professor_id
            ORDER BY id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":professor_id", $professorId);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id, $professorId) {

    $sql = "SELECT * FROM " . $this->table . " 
            WHERE id = :id AND professor_id = :professor_id
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->bindValue(":professor_id", $professorId);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar(Aluno $aluno) {

    $sql = "UPDATE " . $this->table . " SET
            nome_completo = :nome_completo,
            cpf = :cpf,
            data_nascimento = :data_nascimento,
            email = :email,
            telefone = :telefone,
            status = :status,
            nivel_vocal = :nivel_vocal,
            aulas_contratadas = :aulas_contratadas,
            valor_mensalidade = :valor_mensalidade,
            observacao = :observacao
            WHERE id = :id AND professor_id = :professor_id";

    $stmt = $this->conn->prepare($sql);

    $stmt->bindValue(":nome_completo", $aluno->getNomeCompleto());
    $stmt->bindValue(":cpf", $aluno->getCpf());
    $stmt->bindValue(":data_nascimento", $aluno->getDataNascimento());
    $stmt->bindValue(":email", $aluno->getEmail());
    $stmt->bindValue(":telefone", $aluno->getTelefone());
    $stmt->bindValue(":status", $aluno->getStatus());
    $stmt->bindValue(":nivel_vocal", $aluno->getNivelVocal());
    $stmt->bindValue(":aulas_contratadas", $aluno->getAulasContratadas());
    $stmt->bindValue(":valor_mensalidade", $aluno->getValorMensalidade());
    $stmt->bindValue(":observacao", $aluno->getObservacao());
    $stmt->bindValue(":id", $aluno->getId());
    $stmt->bindValue(":professor_id", $aluno->getProfessorId());

    return $stmt->execute();
    }

    public function excluir($id, $professorId) {

    $sql = "DELETE FROM " . $this->table . " 
            WHERE id = :id AND professor_id = :professor_id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->bindValue(":professor_id", $professorId);

    return $stmt->execute();
    }

    

    
    
}