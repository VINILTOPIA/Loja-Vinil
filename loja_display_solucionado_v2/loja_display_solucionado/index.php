<?php
// Front controller único da Loja Display. Toda requisição passa por aqui (?action=...).
session_start();

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/');

$pdo   = require __DIR__ . '/config/conexao.php';
$rotas = require __DIR__ . '/config/rotas.php';
require __DIR__ . '/config/helpers.php';

$action = $_GET['action'] ?? 'home';
if (!isset($rotas[$action])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

[$classe, $metodo] = $rotas[$action];
require __DIR__ . "/Controller/$classe.php";
(new $classe($pdo))->$metodo();
