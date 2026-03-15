<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";

$lista = ColaboradoresController::listar();
?>

<h2>Gestão de Colaboradores</h2>

<a href="?page=colaboradores_cadastrar">Cadastrar novo colaborador</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Telefone</th>

        <!-- COLUNA DE CARGO -->
        <th>Cargo</th>

        <!-- 🔥 ALTERAÇÃO AQUI: nova coluna para exibir o departamento -->
        <th>Departamento</th>
        <!-- FIM DA ALTERAÇÃO -->

        <th>Ações</th>
    </tr>

    <?php foreach ($lista as $colab): ?>
        <tr>
            <td><?= $colab['id'] ?></td>
            <td><?= $colab['nome'] ?></td>
            <td><?= $colab['email'] ?></td>
            <td><?= $colab['telefone'] ?></td>

            <!-- CARGO -->
            <td><?= $colab['cargo_nome'] ?: '—' ?></td>

            <!-- 🔥 ALTERAÇÃO AQUI: exibir o nome do departamento -->
            <td><?= $colab['departamento_nome'] ?: '—' ?></td>
            <!-- FIM DA ALTERAÇÃO -->

            <td>
                <a href='?page=colaboradores_editar&id=<?= $colab['id'] ?>'>Editar</a> |
                
                <a href='?page=colaboradores_excluir&id=<?= $colab['id'] ?>'
                   onclick="return confirm('Tem certeza que deseja excluir o colaborador <?= $colab['nome'] ?>? Esta ação não pode ser desfeita.');">
                   Excluir
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>