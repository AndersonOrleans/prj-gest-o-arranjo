<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'ADM') {
    header("Location: ../view/login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/UsuarioDAO.php";
require_once "../model/ProfessorDAO.php";

$db = new Database();
$conn = $db->conectar();

$nome = $_POST['nome'] ?? '';
$sobrenome = $_POST['sobrenome'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$usuarioDAO = new UsuarioDAO($conn);
$professorDAO = new ProfessorDAO($conn);

$usuarioId = $usuarioDAO->salvar($email, $senhaHash, 'PROFESSOR');
$professorDAO->salvar($nome, $sobrenome, $telefone, $usuarioId);

echo "Professor cadastrado com sucesso!";