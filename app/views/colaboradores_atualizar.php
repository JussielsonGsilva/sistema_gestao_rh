<?php

/**
 * Rota de ação: atualiza um colaborador e volta para a listagem.
 */

require_once __DIR__ . "/../controllers/ColaboradoresController.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ?page=colaboradores");
    exit;
}

// O controller já grava a mensagem de sessão e redireciona
ColaboradoresController::atualizar($_POST);
exit;
