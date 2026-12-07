<?php
// Ponto de entrada único: sessão, constantes, conexão e despacho para o Controller.
session_start();

$dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim($dir, '/') . '/');

require __DIR__ . '/config/helpers.php';
$pdo = require __DIR__ . '/config/conexao.php';
$rotas = require __DIR__ . '/config/rotas.php';

$action = (string)($_GET['action'] ?? '');
if ($action === '') $action = 'home';

if (!isset($rotas[$action])) {
    http_response_code(404);
    echo 'Página não encontrada.';
    exit;
}

[$classe, $metodo] = $rotas[$action];
require_once __DIR__ . '/Controller/' . $classe . '.php';
(new $classe($pdo))->$metodo();
