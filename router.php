<?php
// Si estamos usando el servidor embebido de PHP
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $fullPath = __DIR__ . $path;

    // Si el archivo o directorio existe físicamente, permitir que el servidor lo maneje
    if (is_file($fullPath)) {
        return false; // Servir el archivo estático
    }
}

// Para todas las demás solicitudes, redirigir a index.php
require_once __DIR__ . '/index.php';