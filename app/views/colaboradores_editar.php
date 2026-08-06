<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";
require_once __DIR__ . "/../controllers/CargosController.php"; // já existia
require_once __DIR__ . "/../controllers/DepartamentosController.php"; // 🔥 ALTERAÇÃO AQUI

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<h2>ID inválido.</h2>";
    echo "<a href='?page=colaboradores'>Voltar</a>";
    exit;
}

$colab = ColaboradoresController::buscarPorId($id);

if (!$colab) {
    echo "<h2>Colaborador não encontrado.</h2>";
    echo "<a href='?page=colaboradores'>Voltar</a>";
    exit;
}

$cargos = CargosController::listar();
$departamentos = DepartamentosController::listar(); // 🔥 ALTERAÇÃO AQUI
?>

<h2>Editar Colaborador</h2>

<form method="POST" action="?page=colaboradores_atualizar">
    <?= campoTokenCsrf() ?>
    <input type="hidden" name="id" value="<?= $colab['id'] ?>">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($colab['nome'] ?? '') ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($colab['email'] ?? '') ?>" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" id="telefone" maxlength="15"
           value="<?= htmlspecialchars($colab['telefone'] ?? '') ?>" oninput="mascaraTelefone(this)">
    <br><br>

    <!-- CAMPO DE CARGO -->
    <label>Cargo:</label><br>
    <select name="cargo_id">
        <option value="">Selecione um cargo</option>

        <?php foreach ($cargos as $cargo): ?>
            <option value="<?= $cargo['id'] ?>"
                <?= $cargo['id'] == $colab['cargo_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cargo['nome'] ?? '') ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <!-- 🔥 ALTERAÇÃO AQUI: CAMPO DE DEPARTAMENTO -->
    <label>Departamento:</label><br>
    <select name="departamento_id">
        <option value="">Selecione um departamento</option>

        <?php foreach ($departamentos as $dep): ?>
            <option value="<?= $dep['id'] ?>"
                <?= $dep['id'] == $colab['departamento_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($dep['nome'] ?? '') ?>
            </option>
        <?php endforeach; ?>

    </select>
    <br><br>
    <!-- FIM DA ALTERAÇÃO -->

    <button type="submit">Salvar alterações</button>
</form>

<script>
function mascaraTelefone(campo) {
    let valor = campo.value.replace(/\D/g, "");

    if (valor.length > 11) valor = valor.slice(0, 11);

    if (valor.length > 10) {
        valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, "($1) $2-$3");
    } else if (valor.length > 6) {
        valor = valor.replace(/(\d{2})(\d{4})(\d{0,4})/, "($1) $2-$3");
    } else if (valor.length > 2) {
        valor = valor.replace(/(\d{2})(\d{0,5})/, "($1) $2");
    } else if (valor.length > 0) {
        valor = valor.replace(/(\d{0,2})/, "($1");
    }

    campo.value = valor;
}
</script>