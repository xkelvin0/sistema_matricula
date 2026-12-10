<?php
/**
 * Redireccion a la carpeta publica.
 * Permite abrir el proyecto como http://localhost/matricula-ej-asistida/
 */
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
header('Location: ' . $base . '/public/index.php');
exit;
