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

$id = $_POST['id'] ?? '';
$usuarioId = $_POST['usuario_id'] ?? '';

$nome = $_POST['nome'] ?? '';
$sobrenome = $_POST['sobrenome'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$email = $_POST['email'] ?? '';

$professorDAO = new ProfessorDAO($conn);
$usuarioDAO = new UsuarioDAO($conn);

$professorDAO->atualizar($id, $nome, $sobrenome, $telefone);
$usuarioDAO->atualizarEmail($usuarioId, $email);

header("Location: ../view/listar_professores.php");
exit();