<?php
// Header e menu só aparecem para quem está autenticado. A tela de login
// também passa por este layout e exibia o menu inteiro do sistema mais o
// botão "Sair" para um visitante que ainda não entrou — os links não
// levavam a lugar nenhum, já que toda rota interna exige sessão.
$usuarioAutenticado = isset($_SESSION['usuario']);

if ($usuarioAutenticado) {
    require __DIR__ . "/header.php";
    require __DIR__ . "/menu.php";
} else {
    // Sem menu lateral, mas o CSS continua sendo necessário
    echo '<link rel="stylesheet" href="public/css/estilo.css">';
}
?>

<main style="<?= $usuarioAutenticado ? 'margin-left:164px;' : 'max-width:420px; margin:40px auto;' ?> padding:20px;">

    <?php
    // No topo do conteúdo, e não depois do rodapé como antes: uma
    // confirmação exibida abaixo do footer passa despercebida.
    exibirMensagem();
    ?>

    <?php require $viewPath; ?>
</main>

<?php
require __DIR__ . "/footer.php";
