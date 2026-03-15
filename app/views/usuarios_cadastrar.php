
<!-- MENSAGEM CASO USUARIOJ JA CADASTRADO -->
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


<h2>Cadastrar Usuário</h2>

<form method="POST" action="?page=usuarios_salvar">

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