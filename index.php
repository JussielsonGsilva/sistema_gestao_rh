<?php

/**
 * Ponto de entrada e roteador do sistema.
 *
 * Nenhuma saída pode ser emitida neste arquivo antes do carregamento das
 * views: as rotas de ação terminam em header("Location: ..."), e o PHP
 * recusa qualquer cabeçalho depois que o primeiro byte do corpo foi
 * enviado. A versão anterior imprimia a tag <link> do CSS logo no início,
 * o que fazia login e cadastros dependerem de output_buffering estar
 * ligado no servidor — com o buffer desligado, nem o login funcionava.
 * O CSS passou a ser carregado em app/views/layout/header.php.
 */

require_once __DIR__ . "/app/config/conexao.php";
require_once __DIR__ . "/app/servicos/mensagens.php";
require_once __DIR__ . "/app/servicos/csrf.php";

date_default_timezone_set('America/Fortaleza');

session_set_cookie_params([
    // HttpOnly impede que JavaScript leia o cookie de sessão, o que
    // limita o estrago de um XSS: o invasor não leva a sessão junto.
    'httponly' => true,
    // Lax barra o envio do cookie em requisições vindas de outro site,
    // que é o vetor usado em CSRF.
    'samesite' => 'Lax',
    // Secure só quando a conexão é HTTPS: marcar em HTTP faria o
    // navegador descartar o cookie e ninguém conseguiria entrar.
    'secure'   => !empty($_SERVER['HTTPS']),
]);

session_start();

/* ============================================================
   VALIDAÇÃO DA ROTA
   ============================================================ */

$page = $_GET['page'] ?? 'home';

// Só letras minúsculas, números e sublinhado. Sem isso, o valor da URL
// entrava direto na montagem do caminho do arquivo, e ?page=../config/conexao
// escapava da pasta de views para executar outro arquivo do projeto.
if (!preg_match('/^[a-z0-9_]+$/', $page)) {
    $page = '404';
}

/* ============================================================
   CONTROLE DE ACESSO
   ============================================================ */

// Rotas acessíveis sem estar autenticado.
//
// usuarios_cadastrar e usuarios_salvar saíram desta lista: qualquer
// visitante criava uma conta e entrava vendo todos os colaboradores da
// empresa, com nome, e-mail, telefone, cargo e departamento. A tela
// continua existindo, mas agora só para quem já está autenticado.
$rotasPublicas = ['login', 'login_validar'];

if (!isset($_SESSION['usuario']) && !in_array($page, $rotasPublicas, true)) {
    header("Location: ?page=login");
    exit;
}

/* ============================================================
   ROTAS DE AÇÃO

   Gravam, alteram ou apagam dados e terminam redirecionando. Rodam
   antes do layout justamente porque o layout já imprimiria HTML.
   ============================================================ */

$rotasDeAcao = [
    'login_validar',
    'logout',
    'usuarios_salvar',
    'cargos_salvar',
    'cargos_atualizar',
    'cargos_excluir_confirmar',
    'departamentos_salvar',
    'departamentos_atualizar',
    'departamentos_excluir',
    'colaboradores_salvar',
    'colaboradores_atualizar',
    'colaboradores_excluir',
];

// Toda rota de ação passa por aqui antes de tocar no banco. Validar num
// ponto só evita o risco de esquecer a checagem em um arquivo novo.
if (in_array($page, $rotasDeAcao, true)) {

    // Ação por GET é o que torna o CSRF trivial: basta um <img src="...">
    // numa página qualquer para o navegador da vítima disparar a
    // requisição com o cookie de sessão junto.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: ?page=home");
        exit;
    }

    // Quem ainda não entrou volta para o login; o resto, para a home
    exigirTokenCsrf($page === 'login_validar' ? '?page=login' : '?page=home');
}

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

if (in_array($page, $rotasDeAcao, true)) {
    $caminhoAcao = __DIR__ . "/app/views/{$page}.php";

    if (file_exists($caminhoAcao)) {
        require $caminhoAcao;
        exit;
    }
}

/* ============================================================
   ROTAS DE EXIBIÇÃO
   ============================================================ */

$viewPath = __DIR__ . "/app/views/{$page}.php";
$layout   = __DIR__ . "/app/views/layout/layout.php";

// Segunda barreira, além da validação do nome: o arquivo resolvido tem
// de estar mesmo dentro da pasta de views.
$pastaViews = realpath(__DIR__ . "/app/views");
$caminhoReal = realpath($viewPath);

if ($caminhoReal === false || !str_starts_with($caminhoReal, $pastaViews . DIRECTORY_SEPARATOR)) {
    $viewPath = __DIR__ . "/app/views/404.php";
}

require $layout;
