
<?php
// O bloco de mensagem que existia aqui foi removido: quem exibe agora e
// o layout, com cor conforme o tipo e com escape.
?>

<h2>Cadastrar Usuário</h2>

<form method="POST" action="?page=usuarios_salvar">
    <?= campoTokenCsrf() ?>

    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" 
           required
           pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}"
           title="A senha deve ter no mínimo 8 caracteres, incluindo letra maiúscula, minúscula, número e símbolo especial."
    ><br><br>

    <label>Confirmar Senha:</label><br>
    <input type="password" name="confirmar_senha" required><br><br>

    <button type="submit">Cadastrar</button>
</form>

<script>
    setTimeout(() => {
        const alerta = document.getElementById('alerta-msg');
        if (alerta) {
            alerta.style.opacity = '0';
            setTimeout(() => alerta.remove(), 500);
        }
    }, 2000);
</script>