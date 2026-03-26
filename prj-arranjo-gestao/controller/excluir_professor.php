<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'ADM') {
    header("Location: ../view/login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/ProfessorDAO.php";
require_once "../model/UsuarioDAO.php";

$db = new Database();
$conn = $db->conectar();

$id = $_GET['id'] ?? '';

$professorDAO = new ProfessorDAO($conn);
$professor = $professorDAO->buscarPorId($id);

if (!$professor) {
    echo "Professor não encontrado!";
    exit();
}

$usuarioId = $professor['usuario_id'];

$professorDAO->excluir($id);
$usuarioDAO = new UsuarioDAO($conn);
$usuarioDAO->excluir($usuarioId);

header("Location: ../view/listar_professores.php");
exit();