<?php
require_once __DIR__ . "/../controllers/DepartamentosController.php";

DepartamentosController::salvar();

header("Location: ?page=departamentos");
exit;
