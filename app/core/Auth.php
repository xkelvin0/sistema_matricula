<?php
declare(strict_types=1);

/**
 * Control de sesiones y proteccion de las rutas administrativas.
 */
final class Auth
{
    public static function intentar(string $usuario, string $password): bool
    {
        $fila = Database::uno(
            'SELECT id, usuario, nombres, apellidos, email, password_hash, rol, activo
               FROM usuarios WHERE usuario = :usuario LIMIT 1',
            [':usuario' => $usuario]
        );

        if ($fila === null || (int) $fila['activo'] !== 1) {
            return false;
        }

        if (!password_verify($password, (string) $fila['password_hash'])) {
            return false;
        }

        // Rehash automatico si el algoritmo por defecto cambio
        if (password_needs_rehash((string) $fila['password_hash'], PASSWORD_DEFAULT)) {
            Database::ejecutar(
                'UPDATE usuarios SET password_hash = :hash WHERE id = :id',
                [':hash' => password_hash($password, PASSWORD_DEFAULT), ':id' => $fila['id']]
            );
        }

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id'        => (int) $fila['id'],
            'usuario'   => $fila['usuario'],
            'nombres'   => $fila['nombres'],
            'apellidos' => $fila['apellidos'],
            'email'     => $fila['email'],
            'rol'       => $fila['rol'],
        ];

        Database::ejecutar('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id', [':id' => $fila['id']]);

        return true;
    }

    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['usuario']['id']) ? (int) $_SESSION['usuario']['id'] : null;
    }

    public static function autenticado(): bool
    {
        return isset($_SESSION['usuario']['id']);
    }

    /** Corta la ejecucion si el visitante no inicio sesion como personal autorizado. */
    public static function requerir(): void
    {
        if (!self::autenticado()) {
            flash('error', 'Debes iniciar sesion para acceder al panel administrativo.');
            redirigir('login');
        }
    }

    public static function cerrarSesion(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
    }
}
