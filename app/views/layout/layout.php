<?php
require __DIR__ . "/header.php";
require __DIR__ . "/menu.php";
?>

<main style="margin-left:164px; padding:20px;">
    <?php require $viewPath; ?>
</main>

<?php
require __DIR__ . "/footer.php";
?>

<?php if (isset($_SESSION['mensagem'])): ?>
    <div style="
        background: #d4edda;
        color: #155724;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 15px;
        border: 1px solid #c3e6cb;
        font-weight: bold;
    ">
        <?= $_SESSION['mensagem']; ?>
    </div>
    <?php unset($_SESSION['mensagem']); ?>
<?php endif; ?>
