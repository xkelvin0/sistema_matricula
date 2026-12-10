<?php
declare(strict_types=1);

final class Historial
{
    public static function porMatricula(int $matriculaId): array
    {
        return Database::todos(
            'SELECT h.*, u.nombres AS usuario_nombres, u.apellidos AS usuario_apellidos, u.usuario
               FROM historial_estados h
               LEFT JOIN usuarios u ON u.id = h.usuario_id
              WHERE h.matricula_id = :id
              ORDER BY h.creado_en ASC, h.id ASC',
            [':id' => $matriculaId]
        );
    }

    public static function recientes(int $limite = 30): array
    {
        $limite = max(5, min($limite, 200));
        return Database::todos(
            "SELECT h.*, m.codigo, u.usuario,
                    CONCAT(e.nombres, ' ', e.apellidos) AS estudiante
               FROM historial_estados h
               INNER JOIN matriculas m  ON m.id = h.matricula_id
               INNER JOIN estudiantes e ON e.id = m.estudiante_id
               LEFT JOIN usuarios u     ON u.id = h.usuario_id
              ORDER BY h.creado_en DESC, h.id DESC
              LIMIT {$limite}"
        );
    }
}
