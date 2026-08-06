<h2>Cadastrar Cargo</h2>

<form action="?page=cargos_salvar" method="POST">
    <?= campoTokenCsrf() ?>
    <label>Nome do cargo:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao" rows="4"></textarea><br><br>

    <button type="submit">Salvar</button>
</form>

<p><a href="?page=cargos">Voltar</a></p>
