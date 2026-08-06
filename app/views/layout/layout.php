<?php
require __DIR__ . "/header.php";
require __DIR__ . "/menu.php";
?>

<main style="margin-left:164px; padding:20px;">

    <?php if (isset($_SESSION['mensagem'])): ?>
        <!-- A mensagem aparece no topo do conteúdo, e não depois do rodapé
             como antes: uma confirmação exibida abaixo do footer passa
             despercebida, ainda mais em telas com rolagem. -->
        <div style="
            background: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            font-weight: bold;
        ">
            <!-- Escapada: parte das mensagens carrega nome digitado pelo
                 usuário, que sem escape vira HTML na página. -->
            <?= htmlspecialchars($_SESSION['mensagem']) ?>
        </div>
        <?php unset($_SESSION['mensagem']); ?>
    <?php endif; ?>

    <?php require $viewPath; ?>
</main>

<?php
require __DIR__ . "/footer.php";
