<?php
require_once __DIR__ . "/../controllers/CargosController.php";

CargosController::atualizar();

header("Location: ?page=cargos");
exit;
