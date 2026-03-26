<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../view/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel</title>
</head>
<body>

<h2>Painel do Sistema</h2>

<p>Bem-vindo!</p>
<p>Tipo de usuário: <?php echo $_SESSION['tipo']; ?></p>

<?php if ($_SESSION['tipo'] == 'ADM') : ?>

    <a href="../view/cadastrar_professor.php">Cadastrar Professor</a>
    <br><br>

    <a href="../view/listar_professores.php">Listar Professores</a>
    <br><br>

<?php endif; ?>

<?php if ($_SESSION['tipo'] == 'PROFESSOR') : ?>

    <a href="../view/cadastrar_aluno.php">Cadastrar Aluno</a>
    <br><br>

    <a href="../view/listar_alunos.php">Listar Alunos</a>
    <br><br>

<?php endif; ?>

<a href="../view/login.php">Voltar para login</a>

</body>
</html>