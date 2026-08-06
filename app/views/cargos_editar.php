<?php
require_once __DIR__ . "/../controllers/CargosController.php";

$id = $_GET['id'] ?? null;
$cargo = CargosController::buscarPorId($id);

if (!$cargo) {
    echo "<p>Cargo não encontrado.</p>";
    exit;
}
?>

<h2>Editar Cargo</h2>

<form action="?page=cargos_atualizar" method="POST">
    <?= campoTokenCsrf() ?>
    <input type="hidden" name="id" value="<?= $cargo['id'] ?>">

    <label>Nome do cargo:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($cargo['nome'] ?? '') ?>" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao" rows="4"><?= htmlspecialchars($cargo['descricao'] ?? '') ?></textarea><br><br>

    <button type="submit">Atualizar</button>
</form>

<p><a href="?page=cargos">Voltar</a></p>
