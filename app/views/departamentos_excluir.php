<?php
require_once __DIR__ . "/../controllers/DepartamentosController.php";

$id = $_GET['id'] ?? null;

if ($id) {
    DepartamentosController::excluir($id);
}

header("Location: ?page=departamentos");
exit;
