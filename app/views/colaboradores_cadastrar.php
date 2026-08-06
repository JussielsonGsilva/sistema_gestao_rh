<h2>Cadastrar Colaborador</h2>

 <!-- MENSAGEM PARA CASO JÁ TENHA UM EMAIL CADASTRADO -->
<?php if (!empty($_SESSION['mensagem'])): ?>
    <div id="alerta-msg" style="
        background: #ffdddd;
        color: #a30000;
        padding: 10px;
        border-left: 4px solid #a30000;
        margin-bottom: 15px;
        border-radius: 5px;
        transition: opacity 0.5s ease;
    ">
        <?php 
            echo $_SESSION['mensagem']; 
            unset($_SESSION['mensagem']); 
        ?>
    </div>
<?php endif; ?>


<form method="POST" action="?page=colaboradores_salvar">
    <?= campoTokenCsrf() ?>
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" id="telefone" maxlength="15" oninput="mascaraTelefone(this)">
    <br><br>

    <?php
    require_once __DIR__ . "/../controllers/CargosController.php";
    $cargos = CargosController::listar();

    // 🔥 ALTERAÇÃO AQUI: carregando departamentos
    require_once __DIR__ . "/../controllers/DepartamentosController.php";
    $departamentos = DepartamentosController::listar();
    ?>

    <!-- CAMPO DE CARGO -->
    <label>Cargo:</label><br>
    <select name="cargo_id">
        <option value="">Selecione um cargo</option>
        <?php foreach ($cargos as $cargo): ?>
            <option value="<?= $cargo['id'] ?>">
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
            <option value="<?= $dep['id'] ?>">
                <?= htmlspecialchars($dep['nome'] ?? '') ?>
            </option>
        <?php endforeach; ?>

    </select>
    <br><br>

    <button type="submit">Salvar</button>
    <p><a href="?page=colaboradores">Voltar</a></p>
</form>

<script>
function mascaraTelefone(campo) {
    let valor = campo.value.replace(/\D/g, "");

    if (valor.length > 11) {
        valor = valor.slice(0, 11);
    }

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

<script>
    setTimeout(() => {
        const alerta = document.getElementById('alerta-msg');
        if (alerta) {
            alerta.style.opacity = '0';
            setTimeout(() => alerta.remove(), 500); // remove após o fade
        }
    }, 2000); // 2 segundos
</script>