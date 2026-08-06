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

    <a href='?page=logout' style="
        color:#ffcc00;
        font-weight:bold;
        text-decoration:none;
        padding:6px 12px;
        border-radius:4px;
    ">
        Sair
    </a>
</header>
