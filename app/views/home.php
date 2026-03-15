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

/* ============================================
   Buscando os 3 últimos colaboradores
=============================================== */
$ultimos = ColaboradoresController::ultimoCadastro();

/* Total de colaboradores */
$lista = ColaboradoresController::listar();
$total = count($lista);
?>

<!-- ============================
     INDICADORES (KPIs)
=============================== -->
<h3>Visão Geral</h3>

<ul>
    <li><strong>Total de colaboradores:</strong> <?= $total ?></li>
    <li><strong>Colaboradores ativos:</strong> <?= $total ?></li>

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
                <strong><?= $colab['nome'] ?></strong> — 
                <?= $colab['email'] ?> — 
                <?= $colab['telefone'] ?> — 
                Cargo: <?= $colab['cargo_nome'] ?: '—' ?> —
                
                <!-- 🔥 ALTERAÇÃO AQUI: exibindo o departamento -->
                Departamento: <?= $colab['departamento_nome'] ?: '—' ?>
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