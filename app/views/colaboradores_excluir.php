<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $resultado = ColaboradoresController::excluir($id);

    if ($resultado) {
        echo "<h2>Colaborador excluído com sucesso!</h2>";
    } else {
        echo "<h2>Erro ao excluir colaborador.</h2>";
    }
} else {
    echo "<h2>ID inválido.</h2>";
}

echo "<br><a href='?page=colaboradores'>Voltar</a>";