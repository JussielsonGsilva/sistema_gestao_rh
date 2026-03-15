<?php
require_once __DIR__ . "/../controllers/CargosController.php";

CargosController::salvar();

header("Location: ?page=cargos");
exit;
