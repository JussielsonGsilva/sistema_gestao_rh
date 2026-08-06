<?php
require_once __DIR__ . "/../controllers/CargosController.php";

$id = $_GET['id'] ?? null;
$cargo = CargosController::buscarPorId($id);

if (!$cargo) {
    echo "<p>Cargo não encontrado.</p>";
    exit;
}
?>

<h2>Excluir Cargo</h2>

<p>Tem certeza que deseja excluir o cargo <strong><?= htmlspecialchars($cargo['nome'] ?? '') ?></strong>?</p>

<form action="?page=cargos_excluir_confirmar" method="POST">
    <?= campoTokenCsrf() ?>
    <input type="hidden" name="id" value="<?= $cargo['id'] ?>">
    <button type="submit">Sim, excluir</button>
</form>

<p><a href="?page=cargos">Cancelar</a></p>
