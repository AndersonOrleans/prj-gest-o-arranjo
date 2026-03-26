<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'PROFESSOR') {
    header("Location: login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/ProfessorDAO.php";
require_once "../model/AlunoDAO.php";

$db = new Database();
$conn = $db->conectar();

$professorDAO = new ProfessorDAO($conn);
$professor = $professorDAO->buscarPorUsuarioId($_SESSION['id']);

if (!$professor) {
    echo "Professor não encontrado!";
    exit();
}

$alunoDAO = new AlunoDAO($conn);
$alunos = $alunoDAO->listarPorProfessor($professor['id']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Alunos</title>
</head>
<body>

<h2>Meus Alunos</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome Completo</th>
        <th>CPF</th>
        <th>Data Nascimento</th>
        <th>E-mail</th>
        <th>Telefone</th>
        <th>Status</th>
        <th>Nível Vocal</th>
        <th>Aulas Contratadas</th>
        <th>Valor Mensalidade</th>
        <th>Observação</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($alunos as $aluno): ?>
       
        <tr>
            <td><?php echo $aluno['id']; ?></td>
            <td><?php echo $aluno['nome_completo']; ?></td>
            <td><?php echo $aluno['cpf']; ?></td>
            <td><?php echo $aluno['data_nascimento']; ?></td>
            <td><?php echo $aluno['email']; ?></td>
            <td><?php echo $aluno['telefone']; ?></td>
            <td><?php echo $aluno['status']; ?></td>
            <td><?php echo $aluno['nivel_vocal']; ?></td>
            <td><?php echo $aluno['aulas_contratadas']; ?></td>
            <td><?php echo $aluno['valor_mensalidade']; ?></td>
            <td><?php echo $aluno['observacao']; ?></td>
            <td>
            <a href="editar_aluno.php?id=<?php echo $aluno['id']; ?>">Editar</a>
            |
            <a href="../controller/excluir_aluno.php?id=<?php echo $aluno['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este aluno?')">Excluir</a>
            </td>
        </tr>

    <?php endforeach; ?>
</table>

<br>
<a href="../public/painel.php">Voltar</a>

</body>
</html>