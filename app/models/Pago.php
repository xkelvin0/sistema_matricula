<?php
declare(strict_types=1);

final class Pago
{
    public static function registrar(array $d): int
    {
        Database::ejecutar(
            'INSERT INTO pagos (matricula_id, metodo_pago_id, monto, numero_operacion, fecha_pago,
                                comprobante_archivo, comprobante_original, comprobante_mime, comprobante_peso, estado)
             VALUES (:matricula, :metodo, :monto, :operacion, :fecha,
                     :archivo, :original, :mime, :peso, :estado)',
            [
                ':matricula' => $d['matricula_id'],
                ':metodo'    => $d['metodo_pago_id'],
                ':monto'     => $d['monto'],
                ':operacion' => $d['numero_operacion'],
                ':fecha'     => $d['fecha_pago'],
                ':archivo'   => $d['comprobante_archivo'],
                ':original'  => $d['comprobante_original'],
                ':mime'      => $d['comprobante_mime'],
                ':peso'      => $d['comprobante_peso'],
                ':estado'    => 'registrado',
            ]
        );
        return Database::ultimoId();
    }

    public static function porMatricula(int $matriculaId): array
    {
        return Database::todos(
            'SELECT p.*, mp.nombre AS metodo_nombre, mp.titular
               FROM pagos p
               LEFT JOIN metodos_pago mp ON mp.id = p.metodo_pago_id
              WHERE p.matricula_id = :id
              ORDER BY p.creado_en DESC',
            [':id' => $matriculaId]
        );
    }

    public static function buscarPorId(int $id): ?array
    {
        return Database::uno(
            'SELECT p.*, m.codigo AS matricula_codigo
               FROM pagos p INNER JOIN matriculas m ON m.id = p.matricula_id
              WHERE p.id = :id LIMIT 1',
            [':id' => $id]
        );
    }

    public static function totalRegistrado(int $matriculaId): float
    {
        return (float) Database::valor(
            "SELECT COALESCE(SUM(monto), 0) FROM pagos WHERE matricula_id = :id AND estado <> 'observado'",
            [':id' => $matriculaId]
        );
    }
}
