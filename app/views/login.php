<h2>Acesso ao Sistema</h2>

<?php
if (isset($_SESSION['mensagem'])) {
    echo "<p id='mensagem' style='color: green; font-weight: bold;'>" . $_SESSION['mensagem'] . "</p>";
    unset($_SESSION['mensagem']);
}

?>

<form method="POST" action="?page=login_validar">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">Entrar</button>
</form>

<script>
    setTimeout(() => {
        const msg = document.getElementById('mensagem');
        if (msg) {
            msg.style.transition = "opacity 0.8s";
            msg.style.opacity = "0";

            setTimeout(() => msg.remove(), 800);
        }
    }, 2000);
</script>

<!-- Link fora do formulário -->
<div style="margin-top: 15px;">
    <a href="?page=usuarios_cadastrar" 
       style="font-weight: bold; color: #003366; text-decoration: none;">
       Cadastro de Usuário
    </a>
</div>