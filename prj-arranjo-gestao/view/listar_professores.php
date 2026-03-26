<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'ADM') {
    header("Location: login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/ProfessorDAO.php";

$db = new Database();
$conn = $db->conectar();

$professorDAO = new ProfessorDAO($conn);
$professores = $professorDAO->listar();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Professores</title>
</head>
<body>

<h2>Professores Cadastrados</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Sobrenome</th>
        <th>Telefone</th>
        <th>E-mail</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($professores as $professor): ?>
        <tr>
            <td><?php echo $professor['id']; ?></td>
            <td><?php echo $professor['nome']; ?></td>
            <td><?php echo $professor['sobrenome']; ?></td>
            <td><?php echo $professor['telefone']; ?></td>
            <td><?php echo $professor['email']; ?></td>
            <td>
                <a href="editar_professor.php?id=<?php echo $professor['id']; ?>">Editar</a>
                |
                <a href="../controller/excluir_professor.php?id=<?php echo $professor['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este professor?')">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="../public/painel.php">Voltar</a>

</body>
</html>