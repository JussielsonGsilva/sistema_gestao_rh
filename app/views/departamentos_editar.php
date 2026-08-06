<?php
require_once __DIR__ . "/../controllers/DepartamentosController.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<h2>ID inválido.</h2>";
    exit;
}

$dep = DepartamentosController::buscarPorId($id);

if (!$dep) {
    echo "<h2>Departamento não encontrado.</h2>";
    exit;
}
?>

<h2>Editar Departamento</h2>

<form method="POST" action="?page=departamentos_atualizar">
    <?= campoTokenCsrf() ?>

    <input type="hidden" name="id" value="<?= $dep['id'] ?>">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($dep['nome'] ?? '') ?>" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"><?= htmlspecialchars($dep['descricao'] ?? '') ?></textarea><br><br>

    <button type="submit">Salvar alterações</button>
</form>
