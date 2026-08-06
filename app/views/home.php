<style>
    body {
        font-size: bold;
        background-image: url('public/img/sala_rh.png'); /* coloque o nome exato da sua imagem */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

</style>

<h2>
    Bem-vindo, <?php echo $_SESSION['usuario']['nome']; ?>!
</h2>
<p>Sistema de Gestão de RH</p>
<p>Gerencie colaboradores, cargos e informações essenciais de forma simples e eficiente.</p>

<hr>

<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";
require_once __DIR__ . "/../controllers/CargosController.php";
require_once __DIR__ . "/../controllers/DepartamentosController.php";

/* ============================================
   Buscando os 3 últimos colaboradores
=============================================== */
$ultimos = ColaboradoresController::ultimoCadastro();

$total         = ColaboradoresController::contar();
$totalCargos   = CargosController::contar();
$totalDeptos   = DepartamentosController::contar();
$incompletos   = ColaboradoresController::contarCadastrosIncompletos();
?>

<!-- ============================
     INDICADORES (KPIs)
=============================== -->
<h3>Visão Geral</h3>

<ul>
    <li><strong>Total de colaboradores:</strong> <?= $total ?></li>
    <li><strong>Cargos cadastrados:</strong> <?= $totalCargos ?></li>
    <li><strong>Departamentos cadastrados:</strong> <?= $totalDeptos ?></li>

    <?php
    // A linha "Colaboradores ativos" foi removida: exibia o mesmo número
    // do total, porque o sistema não tem nenhum campo de situação. Um
    // indicador que repete o de cima não informa nada e ainda dá a
    // entender que existe um controle de ativo/inativo que não existe.
    ?>

    <?php if ($incompletos['sem_cargo'] > 0 || $incompletos['sem_departamento'] > 0): ?>
        <li>
            <strong>Cadastros incompletos:</strong>
            <?= $incompletos['sem_cargo'] ?> sem cargo,
            <?= $incompletos['sem_departamento'] ?> sem departamento
        </li>
    <?php endif; ?>

    <?php if (!empty($ultimos)): ?>
        <li><strong>Último cadastro:</strong>
            <?= date("d/m/Y H:i", strtotime($ultimos[0]['criado_em'])) ?>
        </li>
    <?php else: ?>
        <li><strong>Último cadastro:</strong> Nenhum registro encontrado</li>
    <?php endif; ?>
</ul>

<hr>

<!-- ============================
     ACESSOS RÁPIDOS
=============================== -->
<h3>Acessos Rápidos</h3>
<ul>
    <li><a href="?page=colaboradores">Listar colaboradores</a></li>
    <li><a href="?page=colaboradores_cadastrar">Cadastrar novo colaborador</a></li>
</ul>

<hr>

<!-- ============================
     ÚLTIMOS COLABORADORES
=============================== -->
<h3>Últimos colaboradores cadastrados</h3>

<?php if (!empty($ultimos)): ?>
    <ul>
        <?php foreach ($ultimos as $colab): ?>
            <li>
                <strong><?= htmlspecialchars($colab['nome'] ?? '') ?></strong> — 
                <?= htmlspecialchars($colab['email'] ?? '') ?> — 
                <?= htmlspecialchars($colab['telefone'] ?? '') ?> — 
                Cargo: <?= htmlspecialchars($colab['cargo_nome'] ?? '') ?: '—' ?> —
                
                <!-- 🔥 ALTERAÇÃO AQUI: exibindo o departamento -->
                Departamento: <?= htmlspecialchars($colab['departamento_nome'] ?? '') ?: '—' ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Nenhum colaborador cadastrado ainda.</p>
<?php endif; ?>

<hr>

<!-- ============================
     MENSAGEM INSTITUCIONAL
=============================== -->
<h3>Sobre o Sistema</h3>
<p>
    Este sistema foi desenvolvido para facilitar a gestão de colaboradores, 
    centralizando informações e agilizando processos internos de RH.
</p>

<p>Use o menu acima para navegar entre os módulos.</p>