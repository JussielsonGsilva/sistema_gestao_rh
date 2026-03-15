<?php
require_once __DIR__ . "/../controllers/ColaboradoresController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = ColaboradoresController::salvar($_POST);

    if ($resultado) {
        echo "<h2>Colaborador cadastrado com sucesso!</h2>";
        echo "<a href='?page=colaboradores'>Voltar</a>";
    } else {
        echo "<h2>Erro ao cadastrar colaborador.</h2>";
        echo "<a href='?page=colaboradores'>Voltar</a>";
    }
}
