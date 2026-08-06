<?php

/**
 * Rota de ação: exclui um colaborador e volta para a listagem.
 *
 * Antes esta tela imprimia o resultado em HTML solto, fora do padrão das
 * outras exclusões do sistema, que redirecionam com mensagem de sessão.
 */

require_once __DIR__ . "/../controllers/ColaboradoresController.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    $_SESSION['mensagem'] = "Colaborador inválido.";
    header("Location: ?page=colaboradores");
    exit;
}

if (ColaboradoresController::excluir($id)) {
    $_SESSION['mensagem'] = "Colaborador excluído com sucesso!";
} else {
    $_SESSION['mensagem'] = "Não foi possível excluir o colaborador.";
}

header("Location: ?page=colaboradores");
exit;
