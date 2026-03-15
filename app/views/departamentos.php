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
            <td><?= $dep['nome'] ?></td>
            <td><?= $dep['descricao'] ?></td>

            <td>
                <a href='?page=departamentos_editar&id=<?= $dep['id'] ?>'>Editar</a> |
                <a href='?page=departamentos_excluir&id=<?= $dep['id'] ?>'
                   onclick="return confirm('Tem certeza que deseja excluir o departamento <?= $dep['nome'] ?>?');">
                   Excluir
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
