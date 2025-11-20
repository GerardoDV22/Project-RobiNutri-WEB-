<?php
require_once 'controllers/Controller.php';

$controller = new Controller();

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "La acción '$action' no existe en el controlador.";
}
?>