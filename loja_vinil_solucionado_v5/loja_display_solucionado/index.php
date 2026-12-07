<?php
declare(strict_types=1);

session_start();

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/');

require __DIR__ . '/config/helpers.php';
$pdo = require __DIR__ . '/config/conexao.php';
$rotas = require __DIR__ . '/config/rotas.php';

$action = $_GET['action'] ?? 'home';
if (!isset($rotas[$action])) {
    $action = 'home';
}

[$controllerName, $methodName] = $rotas[$action];
$controllerFile = __DIR__ . '/Controller/' . $controllerName . '.php';

if (!is_file($controllerFile)) {
    http_response_code(500);
    exit('Controller não encontrado.');
}

require $controllerFile;
$controller = new $controllerName($pdo);
$controller->$methodName();
