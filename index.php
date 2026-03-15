<?php
session_start();

/* ============================================================
   🔐 VERIFICAÇÃO DE LOGIN
   ============================================================ */
/* ============================================================
   🔐 Vamos permitir o cadastro sem está logado
   ============================================================ */
$page = $_GET['page'] ?? 'home';

if (
    !isset($_SESSION['usuario']) &&
    $page !== 'login' &&
    $page !== 'login_validar' &&
    $page !== 'usuarios_cadastrar' &&
    $page !== 'usuarios_salvar'
) {
    header("Location: ?page=login");
    exit;
}
?>

<link rel="stylesheet" href="public/css/estilo.css">

<?php
require_once __DIR__ . "/app/config/conexao.php";
date_default_timezone_set('America/Fortaleza');

/* ============================================================
   🔄 ROTAS ESPECIAIS (ANTES DAS VIEWS)
   ============================================================ */

if ($page === 'login_validar') {
    require_once __DIR__ . "/app/controllers/LoginController.php";
    LoginController::validar();
    exit;
}

if ($page === 'logout') {
    require_once __DIR__ . "/app/controllers/LoginController.php";
    LoginController::logout();
    exit;
}

if ($page === 'usuarios_salvar') {
    require_once __DIR__ . "/app/controllers/UsuariosController.php";
    UsuariosController::salvar();
    exit;
}

/* ============================================================
   📄 CARREGAMENTO DE VIEWS
   ============================================================ */
$viewPath = __DIR__ . "/app/views/{$page}.php";
$layout   = __DIR__ . "/app/views/layout/layout.php";

if (!file_exists($viewPath)) {
    $viewPath = __DIR__ . "/app/views/404.php";
}

require $layout;
