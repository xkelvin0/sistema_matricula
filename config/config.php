<?php
/**
 * Configuracion general de Matricula EJ Asistida.
 * Ajusta aqui los datos de conexion si tu XAMPP usa otro usuario o contrasena.
 */
declare(strict_types=1);

// ---------- Base de datos (XAMPP por defecto) ----------
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'matricula_ej');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---------- Aplicacion ----------
define('APP_NAME', 'Matricula EJ Asistida');
define('APP_INSTITUCION', 'Escuela de Especializacion Juridica y Comunicacion Estrategica');
define('APP_ENTORNO', 'desarrollo'); // desarrollo | produccion

// ---------- Archivos adjuntos (comprobantes de pago) ----------
define('UPLOAD_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'comprobantes');
define('UPLOAD_MAX_BYTES', 3 * 1024 * 1024); // 3 MB

// Extensiones y tipos MIME permitidos para el comprobante
const UPLOAD_EXT_PERMITIDAS  = ['jpg', 'jpeg', 'png', 'pdf'];
const UPLOAD_MIME_PERMITIDOS = ['image/jpeg', 'image/png', 'application/pdf'];

// ---------- Credenciales iniciales del administrador ----------
// Se aplican al ejecutar public/instalar.php (una sola vez).
define('ADMIN_USUARIO', 'admin');
define('ADMIN_PASSWORD', 'Admin2026$');
define('ADMIN_EMAIL', 'admin@escuelajuridica.edu.pe');
define('ADMIN_NOMBRES', 'Administrador');
define('ADMIN_APELLIDOS', 'Escuela Juridica');
define('OPERADOR_PASSWORD', 'Operador2026$');

// ---------- Estados del proceso de matricula ----------
const ESTADOS_MATRICULA = [
    'recibido'      => 'Recibido',
    'en_revision'   => 'En revision',
    'pago_observado'=> 'Pago observado',
    'confirmado'    => 'Confirmado',
    'acceso_enviado'=> 'Acceso enviado',
];

// Mensaje de "proximo paso" que ve el estudiante en el seguimiento
const PROXIMO_PASO = [
    'recibido'       => 'Tu solicitud fue registrada. El equipo academico revisara tu comprobante en un plazo maximo de 24 horas habiles.',
    'en_revision'    => 'Estamos validando tu pago. No necesitas realizar ninguna accion adicional.',
    'pago_observado' => 'Revisa la observacion del administrador y vuelve a registrar tu comprobante con los datos corregidos.',
    'confirmado'     => 'Tu matricula fue confirmada. Ya puedes descargar o imprimir tu constancia de matricula.',
    'acceso_enviado' => 'Las credenciales del aula virtual fueron enviadas a tu correo electronico y por WhatsApp.',
];
