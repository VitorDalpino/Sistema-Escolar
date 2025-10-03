<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('America/Sao_Paulo');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function ($class) {
    $directories = ['Models', 'Controllers'];
    
    foreach ($directories as $directory) {
        $file = __DIR__ . '/../' . $directory . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/database.php';

define('BASE_URL', 'http://localhost/Trabalho02');
define('SITE_NAME', 'Sistema de Gerenciamento Escolar');
