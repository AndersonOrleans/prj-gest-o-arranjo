<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'PROFESSOR') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Aluno</title>
</head>
<body>

<h2>Cadastrar Aluno</h2>

<form action="../controller/salvar_aluno.php" method="POST">

    <label>Nome completo</label><br>
    <input type="text" name="nome_completo" required><br><br>

    <label>CPF</label><br>
    <input type="text" name="cpf" required><br><br>

    <label>Data de Nascimento</label><br>
    <input type="date" name="data_nascimento"><br><br>

    <label>E-mail</label><br>
    <input type="email" name="email"><br><br>

    <label>Telefone</label><br>
    <input type="text" name="telefone"><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="Ativo">Aluno Ativo</option>
        <option value="Inativo">Aluno Inativo</option>
    </select><br><br>

    <label>Nível Vocal</label><br>
    <select name="nivel_vocal">
        <option value="Iniciante">Iniciante</option>
        <option value="Intermediário">Intermediário</option>
        <option value="Avançado">Avançado</option>
    </select><br><br>

    <label>Aulas contratadas</label><br>
    <input type="number" name="aulas_contratadas"><br><br>

    <label>Valor da Mensalidade</label><br>
    <input type="number" step="0.01" name="valor_mensalidade"><br><br>

    <label>Observação</label><br>
    <textarea name="observacao"></textarea><br><br>

    <button type="submit">Cadastrar Aluno</button>

</form>

<br>
<a href="../public/painel.php">Voltar</a>

</body>
</html>