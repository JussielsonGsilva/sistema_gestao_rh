<?php
require_once __DIR__ . "/../controllers/DepartamentosController.php";

DepartamentosController::atualizar($_POST);

header("Location: ?page=departamentos");
exit;
