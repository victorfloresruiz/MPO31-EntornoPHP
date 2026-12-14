<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$db_host = 'db';
$db_name = 'resell';
$db_user = 'mop31_user';
$db_pass = 'mop31_pass';

define('BASE', str_replace(rtrim($_SERVER['DOCUMENT_ROOT'], '/'), '', str_replace('\\', '/', __DIR__)));

$pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
require __DIR__ . '/includes/functions.php';
csrf_check(); // protegeix tots els POST
