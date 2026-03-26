<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'ADM') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Professor</title>
</head>
<body>

<h2>Cadastrar Professor</h2>

<form action="../controller/salvar_professor.php" method="POST" autocomplete="off">

    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Sobrenome:</label><br>
    <input type="text" name="sobrenome" required><br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" required><br><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">Cadastrar</button>

</form>

<br>
<a href="../public/painel.php">Voltar</a>

</body>
</html>