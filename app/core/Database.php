<?php
declare(strict_types=1);

/**
 * Conexion unica (singleton) a MySQL mediante PDO.
 * Todas las consultas del sistema usan sentencias preparadas.
 */
final class Database
{
    private static ?PDO $pdo = null;

    private function __construct() {}

    public static function conexion(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        try {
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            if (APP_ENTORNO === 'desarrollo') {
                http_response_code(500);
                exit('<h1>No se pudo conectar con MySQL</h1><p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
                    . '</p><p>Verifica que Apache y MySQL esten iniciados en XAMPP y que la base de datos <strong>'
                    . DB_NAME . '</strong> haya sido importada desde phpMyAdmin.</p>');
            }
            http_response_code(500);
            exit('Error de conexion con la base de datos.');
        }

        return self::$pdo;
    }

    /** Ejecuta una consulta preparada y devuelve el statement. */
    public static function ejecutar(string $sql, array $parametros = []): PDOStatement
    {
        $stmt = self::conexion()->prepare($sql);
        $stmt->execute($parametros);
        return $stmt;
    }

    public static function todos(string $sql, array $parametros = []): array
    {
        return self::ejecutar($sql, $parametros)->fetchAll();
    }

    public static function uno(string $sql, array $parametros = []): ?array
    {
        $fila = self::ejecutar($sql, $parametros)->fetch();
        return $fila === false ? null : $fila;
    }

    public static function valor(string $sql, array $parametros = [])
    {
        $valor = self::ejecutar($sql, $parametros)->fetchColumn();
        return $valor === false ? null : $valor;
    }

    public static function ultimoId(): int
    {
        return (int) self::conexion()->lastInsertId();
    }
}
