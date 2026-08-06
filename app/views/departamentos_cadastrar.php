<h2>Cadastrar Departamento</h2>

<form method="POST" action="?page=departamentos_salvar">
    <?= campoTokenCsrf() ?>

    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"></textarea><br><br>

    <button type="submit">Salvar</button>
    <p><a href="?page=departamentos">Voltar</a></p>
</form>
