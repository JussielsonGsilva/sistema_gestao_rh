<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";

$lista = ColaboradoresController::listar();
?>

<h2>Lista de Colaboradores</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Telefone</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($lista as $colab): ?>
        <tr>
            <td><?= $colab['id'] ?></td>
            <td><?= $colab['nome'] ?></td>
            <td><?= $colab['email'] ?></td>
            <td><?= $colab['telefone'] ?></td>
            <td>
                <a href="?page=colaboradores_editar&id=<?= $colab['id'] ?>">Editar</a> |
                <a href="?page=colaboradores_excluir&id=<?= $colab['id'] ?>">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="?page=colaboradores_cadastrar">Cadastrar novo colaborador</a>
