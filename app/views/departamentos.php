<?php
require_once __DIR__ . "/../controllers/DepartamentosController.php";

$lista = DepartamentosController::listar();
?>

<h2>Gestão de Departamentos</h2>

<a href="?page=departamentos_cadastrar">Cadastrar novo departamento</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($lista as $dep): ?>
        <tr>
            <td><?= $dep['id'] ?></td>
            <td><?= htmlspecialchars($dep['nome'] ?? '') ?></td>
            <td><?= htmlspecialchars($dep['descricao'] ?? '') ?></td>

            <td>
                <a href='?page=departamentos_editar&id=<?= $dep['id'] ?>'>Editar</a> |
                <form method="POST" action="?page=departamentos_excluir" style="display:inline;"
                      onsubmit="return confirm('Tem certeza que deseja excluir este departamento?');">
                    <?= campoTokenCsrf() ?>
                    <input type="hidden" name="id" value="<?= $dep['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
