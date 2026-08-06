<?php

/**
 * Rota de ação: grava um novo colaborador e volta para a listagem.
 *
 * Não imprime HTML. A resposta ao usuário vai pela mensagem de sessão,
 * exibida na tela de destino — mesmo padrão das demais ações do sistema.
 */

require_once __DIR__ . "/../controllers/ColaboradoresController.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ?page=colaboradores");
    exit;
}

// O controller já grava a mensagem de sessão e redireciona
ColaboradoresController::salvar();
exit;
