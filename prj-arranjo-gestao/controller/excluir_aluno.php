<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'PROFESSOR') {
    header("Location: ../view/login.php");
    exit();
}

require_once "../config/Database.php";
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

$id = $_GET['id'] ?? '';

$alunoDAO = new AlunoDAO($conn);
$alunoDAO->excluir($id, $professor['id']);

header("Location: ../view/listar_alunos.php");
exit();