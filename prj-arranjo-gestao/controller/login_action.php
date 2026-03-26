<?php
session_start();

require_once "../config/Database.php";
require_once "../model/UsuarioDAO.php";

$db = new Database();
$conn = $db->conectar();

$usuarioDAO = new UsuarioDAO($conn);

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$usuario = $usuarioDAO->login($email, $senha);

if ($usuario) {
    $_SESSION['id'] = $usuario['id'];
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['tipo'] = $usuario['tipo'];

    header("Location: ../public/painel.php");
    exit();
} else {
    echo "Email ou senha inválidos!";
}