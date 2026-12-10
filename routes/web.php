<?php
declare(strict_types=1);

/**
 * Tabla de rutas de la aplicacion.
 * Cada ruta se invoca como index.php?r=nombre.de.la.ruta
 */

$router = new Router();

// ---------- Area publica (estudiante) ----------
$router->registrar('home',                  HomeController::class,        'indice');
$router->registrar('cursos',                CursoController::class,       'catalogo');
$router->registrar('cursos.detalle',        CursoController::class,       'detalle');

$router->registrar('matricula',             MatriculaController::class,   'formulario');
$router->registrar('matricula.guardar',     MatriculaController::class,   'guardar');
$router->registrar('matricula.pago',        MatriculaController::class,   'pago');
$router->registrar('matricula.pago.guardar',MatriculaController::class,   'guardarPago');
$router->registrar('matricula.confirmacion',MatriculaController::class,   'confirmacion');
$router->registrar('matricula.reintentar',  MatriculaController::class,   'reintentar');
$router->registrar('constancia',            MatriculaController::class,   'constancia');

$router->registrar('seguimiento',           SeguimientoController::class, 'consultar');

// ---------- Autenticacion ----------
$router->registrar('login',                 AuthController::class,        'login');
$router->registrar('logout',                AuthController::class,        'logout');

// ---------- Panel administrativo (protegido) ----------
$router->registrar('admin',                 AdminController::class,       'dashboard');
$router->registrar('admin.matriculas',      AdminController::class,       'matriculas');
$router->registrar('admin.matricula',       AdminController::class,       'matricula');
$router->registrar('admin.matricula.estado',AdminController::class,       'actualizarEstado');
$router->registrar('admin.comprobante',     AdminController::class,       'comprobante');
$router->registrar('admin.historial',       AdminController::class,       'historial');
$router->registrar('admin.cursos',          AdminController::class,       'cursos');
$router->registrar('admin.curso',           AdminController::class,       'cursoFormulario');
$router->registrar('admin.curso.guardar',   AdminController::class,       'cursoGuardar');

return $router;
