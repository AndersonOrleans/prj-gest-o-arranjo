<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'PROFESSOR') {
    header("Location: ../view/login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/Aluno.php";
require_once "../model/AlunoDAO.php";
require_once "../model/ProfessorDAO.php";

$db = new Database();
$conn = $db->conectar();

$professorDAO = new ProfessorDAO($conn);
$professor = $professorDAO->buscarPorUsuarioId($_SESSION['id']);

if (!$professor) {
    echo "Professor não encontrado!";
    exit();
}

$aluno = new Aluno();
$aluno->setId($_POST['id'] ?? '');
$aluno->setNomeCompleto($_POST['nome_completo'] ?? '');
$aluno->setCpf($_POST['cpf'] ?? '');
$aluno->setDataNascimento($_POST['data_nascimento'] ?? null);
$aluno->setEmail($_POST['email'] ?? null);
$aluno->setTelefone($_POST['telefone'] ?? null);
$aluno->setStatus($_POST['status'] ?? '');
$aluno->setNivelVocal($_POST['nivel_vocal'] ?? '');
$aluno->setAulasContratadas($_POST['aulas_contratadas'] ?? null);
$aluno->setValorMensalidade($_POST['valor_mensalidade'] ?? null);
$aluno->setObservacao($_POST['observacao'] ?? null);
$aluno->setProfessorId($professor['id']);

$alunoDAO = new AlunoDAO($conn);
$alunoDAO->atualizar($aluno);

header("Location: ../view/listar_alunos.php");
exit();