<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'PROFESSOR') {
    header("Location: login.php");
    exit();
}

require_once "../config/Database.php";
require_once "../model/ProfessorDAO.php";
require_once "../model/AlunoDAO.php";

$id = $_GET['id'] ?? '';

$db = new Database();
$conn = $db->conectar();

$professorDAO = new ProfessorDAO($conn);
$professor = $professorDAO->buscarPorUsuarioId($_SESSION['id']);

if (!$professor) {
    echo "Professor não encontrado!";
    exit();
}

$alunoDAO = new AlunoDAO($conn);
$aluno = $alunoDAO->buscarPorId($id, $professor['id']);

if (!$aluno) {
    echo "Aluno não encontrado!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
</head>
<body>

<h2>Editar Aluno</h2>

<form action="../controller/atualizar_aluno.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $aluno['id']; ?>">

    <label>Nome completo</label><br>
    <input type="text" name="nome_completo" value="<?php echo $aluno['nome_completo']; ?>" required><br><br>

    <label>CPF</label><br>
    <input type="text" name="cpf" value="<?php echo $aluno['cpf']; ?>" required><br><br>

    <label>Data de Nascimento</label><br>
    <input type="date" name="data_nascimento" value="<?php echo $aluno['data_nascimento']; ?>"><br><br>

    <label>E-mail</label><br>
    <input type="email" name="email" value="<?php echo $aluno['email']; ?>"><br><br>

    <label>Telefone</label><br>
    <input type="text" name="telefone" value="<?php echo $aluno['telefone']; ?>"><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="Ativo" <?php echo ($aluno['status'] == 'Ativo') ? 'selected' : ''; ?>>Aluno Ativo</option>
        <option value="Inativo" <?php echo ($aluno['status'] == 'Inativo') ? 'selected' : ''; ?>>Aluno Inativo</option>
    </select><br><br>

    <label>Nível Vocal</label><br>
    <select name="nivel_vocal">
        <option value="Iniciante" <?php echo ($aluno['nivel_vocal'] == 'Iniciante') ? 'selected' : ''; ?>>Iniciante</option>
        <option value="Intermediário" <?php echo ($aluno['nivel_vocal'] == 'Intermediário') ? 'selected' : ''; ?>>Intermediário</option>
        <option value="Avançado" <?php echo ($aluno['nivel_vocal'] == 'Avançado') ? 'selected' : ''; ?>>Avançado</option>
    </select><br><br>

    <label>Aulas contratadas</label><br>
    <input type="number" name="aulas_contratadas" value="<?php echo $aluno['aulas_contratadas']; ?>"><br><br>

    <label>Valor da Mensalidade</label><br>
    <input type="number" step="0.01" name="valor_mensalidade" value="<?php echo $aluno['valor_mensalidade']; ?>"><br><br>

    <label>Observação</label><br>
    <textarea name="observacao"><?php echo $aluno['observacao']; ?></textarea><br><br>

    <button type="submit">Atualizar</button>

</form>

<br>
<a href="listar_alunos.php">Voltar</a>

</body>
</html>