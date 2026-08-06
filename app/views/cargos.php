<h2>Gestão de Cargos</h2>

<p><a href="?page=cargos_cadastrar">Cadastrar novo cargo</a></p>

<?php
require_once __DIR__ . "/../controllers/CargosController.php";
$cargos = CargosController::listar();
?>

<?php if (count($cargos) > 0): ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($cargos as $cargo): ?>
            <tr>
                <td><?= $cargo['id'] ?></td>
                <td><?= htmlspecialchars($cargo['nome'] ?? '') ?></td>
                <td><?= htmlspecialchars($cargo['descricao'] ?? '') ?></td>
                <td>
                    <a href="?page=cargos_editar&id=<?= $cargo['id'] ?>">Editar</a> |
                    <a href="?page=cargos_excluir&id=<?= $cargo['id'] ?>">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Nenhum cargo cadastrado.</p>
<?php endif; ?>
