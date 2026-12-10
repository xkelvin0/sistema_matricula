<?php
declare(strict_types=1);

final class MetodoPago
{
    public static function activos(): array
    {
        return Database::todos('SELECT * FROM metodos_pago WHERE activo = 1 ORDER BY orden ASC, nombre ASC');
    }

    public static function buscarPorId(int $id): ?array
    {
        return Database::uno('SELECT * FROM metodos_pago WHERE id = :id AND activo = 1 LIMIT 1', [':id' => $id]);
    }
}
