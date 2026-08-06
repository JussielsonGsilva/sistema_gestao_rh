<!-- O CSS é carregado aqui, e não no index.php. No index, qualquer byte
     impresso antes das rotas de ação impede o header("Location: ...")
     de funcionar quando o servidor está com output_buffering desligado. -->
<link rel="stylesheet" href="public/css/estilo.css">

<header style="
    background:#003366;
    padding:10px 20px;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
">
    <h1 style="margin:0;">Sistema de Gestão de RH</h1>

    <!-- Formulário e não link: o logout é uma ação, e toda ação do
         sistema passou a exigir POST com token. Como link, qualquer site
         conseguiria derrubar a sessão do usuário com um <img src>. -->
    <form method="POST" action="?page=logout" style="margin:0;">
        <?= campoTokenCsrf() ?>
        <button type="submit" style="
            background:none;
            border:none;
            color:#ffcc00;
            font-weight:bold;
            cursor:pointer;
            padding:6px 12px;
            font-size:1em;
        ">
            Sair
        </button>
    </form>
</header>
