<h2>Acesso ao Sistema</h2>

<?php
// O bloco de mensagem que existia aqui foi removido: o layout ja exibe
// a mensagem pendente, com cor conforme o tipo. Este imprimia tudo em
// verde, inclusive "Usuario ou senha incorretos!", e sem escape.
?>

<form method="POST" action="?page=login_validar">
    <?= campoTokenCsrf() ?>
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

<!-- O link para o cadastro saiu daqui: a tela deixou de ser pública.
     Sistema de RH é de uso interno, e novos acessos são criados por
     quem já está autenticado. -->
<p style="margin-top: 15px; color: #555;">
    <small>
        Sistema de uso interno. Novos acessos são criados por um usuário
        já cadastrado.
    </small>
</p>