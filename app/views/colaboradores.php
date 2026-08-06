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
            <td><?= htmlspecialchars($colab['nome'] ?? '') ?></td>
            <td><?= htmlspecialchars($colab['email'] ?? '') ?></td>
            <td><?= htmlspecialchars($colab['telefone'] ?? '') ?></td>

            <!-- CARGO -->
            <td><?= htmlspecialchars($colab['cargo_nome'] ?? '') ?: '—' ?></td>

            <!-- 🔥 ALTERAÇÃO AQUI: exibir o nome do departamento -->
            <td><?= htmlspecialchars($colab['departamento_nome'] ?? '') ?: '—' ?></td>
            <!-- FIM DA ALTERAÇÃO -->

            <td>
                <a href='?page=colaboradores_editar&id=<?= $colab['id'] ?>'>Editar</a> |
                
                <!-- Formulário POST com token no lugar do link: um link de
                     exclusão é disparado por <img src>, prefetch ou crawler.
                     A confirmação também deixou de interpolar o nome do
                     colaborador dentro do JavaScript — um apóstrofo em
                     "O'Brien" quebrava a string e a pergunta nunca aparecia,
                     de modo que o registro era excluído sem confirmação. -->
                <form method="POST" action="?page=colaboradores_excluir" style="display:inline;"
                      onsubmit="return confirm('Tem certeza que deseja excluir este colaborador? Esta ação não pode ser desfeita.');">
                    <?= campoTokenCsrf() ?>
                    <input type="hidden" name="id" value="<?= $colab['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>