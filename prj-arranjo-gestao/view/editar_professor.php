<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'ADM') {
    header("Location: login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/ProfessorDAO.php";

$id = $_GET['id'] ?? '';

$db = new Database();
$conn = $db->conectar();

$professorDAO = new ProfessorDAO($conn);
$professor = $professorDAO->buscarPorId($id);

if (!$professor) {
    echo "Professor não encontrado!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Professor</title>
</head>
<body>

<h2>Editar Professor</h2>

<form action="../controller/atualizar_professor.php" method="POST" autocomplete="off">

    <input type="hidden" name="id" value="<?php echo $professor['id']; ?>">
    <input type="hidden" name="usuario_id" value="<?php echo $professor['usuario_id']; ?>">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo $professor['nome']; ?>" required><br><br>

    <label>Sobrenome:</label><br>
    <input type="text" name="sobrenome" value="<?php echo $professor['sobrenome']; ?>" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo $professor['telefone']; ?>" required><br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" value="<?php echo $professor['email']; ?>" required><br><br>

    <button type="submit">Atualizar</button>

</form>

<br>
<a href="listar_professores.php">Voltar</a> 

</body>
</html>