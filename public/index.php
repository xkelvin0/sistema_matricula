<?php
/**
 * Matricula EJ Asistida - Punto de entrada unico (Front Controller).
 * Escuela de Especializacion Juridica y Comunicacion Estrategica.
 */
declare(strict_types=1);

$raiz = dirname(__DIR__);

require $raiz . '/config/config.php';

// Errores visibles solo en desarrollo
if (APP_ENTORNO === 'desarrollo') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ---------- Sesion segura ----------
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// ---------- Cabeceras de seguridad ----------
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

// ---------- Carga del nucleo, modelos y controladores ----------
require $raiz . '/app/core/helpers.php';
require $raiz . '/app/core/Database.php';
require $raiz . '/app/core/Controller.php';
require $raiz . '/app/core/Router.php';
require $raiz . '/app/core/Auth.php';
require $raiz . '/app/core/Validador.php';
require $raiz . '/app/core/Archivo.php';

foreach (['Curso', 'Estudiante', 'Matricula', 'Pago', 'MetodoPago', 'Historial'] as $modelo) {
    require $raiz . '/app/models/' . $modelo . '.php';
}

foreach (glob($raiz . '/app/controllers/*.php') ?: [] as $controlador) {
    require $controlador;
}

// ---------- Enrutamiento ----------
/** @var Router $router */
$router = require $raiz . '/routes/web.php';

$ruta = isset($_GET['r']) && is_string($_GET['r']) ? preg_replace('/[^a-z0-9._-]/i', '', $_GET['r']) : 'home';

$router->despachar((string) $ruta);
