<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = ColaboradoresController::atualizar($_POST);

    if ($resultado) {
        echo "<h2>Colaborador atualizado com sucesso!</h2>";
    } else {
        echo "<h2>Erro ao atualizar colaborador.</h2>";
    }
}

echo "<br><a href='?page=colaboradores'>Voltar</a>";
