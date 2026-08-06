<?php

/**
 * Rota de ação: exclui um cargo e volta para a listagem.
 *
 * O token CSRF já foi validado pelo roteador antes de chegar aqui.
 */

require_once __DIR__ . "/../controllers/CargosController.php";

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    definirMensagem("Cargo inválido.", "erro");
    header("Location: ?page=cargos");
    exit;
}

try {
    CargosController::excluir($id);
    definirMensagem("Cargo excluído com sucesso!", "sucesso");
} catch (PDOException $erro) {
    // A chave estrangeira recusa apagar cargo com colaboradores
    // vinculados. Sem este tratamento o usuário via erro 500 e uma
    // página cortada no meio do menu.
    registrarLog('Falha ao excluir cargo: ' . $erro->getMessage());
    definirMensagem(
        "Este cargo tem colaboradores vinculados e não pode ser excluído. "
        . "Altere o cargo dessas pessoas antes.",
        "erro"
    );
}

header("Location: ?page=cargos");
exit;
