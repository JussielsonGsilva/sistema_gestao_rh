<?php

/**
 * Rota de ação: exclui um colaborador e volta para a listagem.
 *
 * Antes esta tela imprimia o resultado em HTML solto, fora do padrão das
 * outras exclusões do sistema, que redirecionam com mensagem de sessão.
 */

require_once __DIR__ . "/../controllers/ColaboradoresController.php";

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    definirMensagem("Colaborador inválido.", "erro");
    header("Location: ?page=colaboradores");
    exit;
}

if (ColaboradoresController::excluir($id)) {
    definirMensagem("Colaborador excluído com sucesso!", "sucesso");
} else {
    definirMensagem("Não foi possível excluir o colaborador.", "erro");
}

header("Location: ?page=colaboradores");
exit;
