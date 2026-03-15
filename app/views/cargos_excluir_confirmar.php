<?php
require_once __DIR__ . "/../controllers/CargosController.php";

CargosController::excluir();

header("Location: ?page=cargos");
exit;
