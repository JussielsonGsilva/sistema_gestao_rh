<?php

/**
 * Rota de ação: exclui um departamento e volta para a listagem.
 *
 * O id vem por POST porque a exclusão deixou de ser um link. O token
 * CSRF já foi validado pelo roteador antes de chegar aqui.
 */

require_once __DIR__ . "/../controllers/DepartamentosController.php";

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    definirMensagem("Departamento inválido.", "erro");
    header("Location: ?page=departamentos");
    exit;
}

try {
    DepartamentosController::excluir($id);
    definirMensagem("Departamento excluído com sucesso!", "sucesso");
} catch (PDOException $erro) {
    // A chave estrangeira recusa apagar departamento com colaboradores
    // vinculados. Sem este tratamento o usuário via uma tela quebrada
    // com erro 500 no meio do menu.
    registrarLog('Falha ao excluir departamento: ' . $erro->getMessage());
    definirMensagem(
        "Este departamento tem colaboradores vinculados e não pode ser excluído. "
        . "Altere o departamento dessas pessoas antes.",
        "erro"
    );
}

header("Location: ?page=departamentos");
exit;
