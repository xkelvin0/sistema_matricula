<?php
declare(strict_types=1);

final class Matricula
{
    private const SELECT_COMPLETO = '
        SELECT m.*,
               e.dni, e.nombres, e.apellidos, e.email, e.celular,
               c.nombre AS curso_nombre, c.codigo AS curso_codigo, c.docente, c.modalidad,
               c.duracion_texto, c.duracion_horas, c.horario, c.certificacion, c.precio
          FROM matriculas m
          INNER JOIN estudiantes e ON e.id = m.estudiante_id
          INNER JOIN cursos c      ON c.id = m.curso_id';

    /** Registra la matricula y genera su codigo unico. */
    public static function crear(int $estudianteId, int $cursoId, float $monto): array
    {
        $pdo = Database::conexion();
        $pdo->beginTransaction();

        try {
            Database::ejecutar(
                'INSERT INTO matriculas (codigo, estudiante_id, curso_id, monto_total, estado)
                 VALUES (:codigo, :estudiante, :curso, :monto, :estado)',
                [
                    ':codigo'     => 'TMP-' . bin2hex(random_bytes(6)),
                    ':estudiante' => $estudianteId,
                    ':curso'      => $cursoId,
                    ':monto'      => $monto,
                    ':estado'     => 'recibido',
                ]
            );

            $id     = Database::ultimoId();
            $codigo = sprintf('EJ-%s-%04d', date('Y'), $id);

            Database::ejecutar('UPDATE matriculas SET codigo = :codigo WHERE id = :id', [':codigo' => $codigo, ':id' => $id]);

            Database::ejecutar(
                'INSERT INTO historial_estados (matricula_id, estado_anterior, estado_nuevo, observacion, usuario_id)
                 VALUES (:matricula, NULL, :estado, :observacion, NULL)',
                [
                    ':matricula'   => $id,
                    ':estado'      => 'recibido',
                    ':observacion' => 'Solicitud de matricula registrada por el estudiante.',
                ]
            );

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return ['id' => $id, 'codigo' => $codigo];
    }

    public static function buscarPorId(int $id): ?array
    {
        return Database::uno(self::SELECT_COMPLETO . ' WHERE m.id = :id LIMIT 1', [':id' => $id]);
    }

    public static function buscarPorCodigo(string $codigo): ?array
    {
        return Database::uno(self::SELECT_COMPLETO . ' WHERE m.codigo = :codigo LIMIT 1', [':codigo' => $codigo]);
    }

    /** Evita que un mismo estudiante solicite dos veces el mismo curso. */
    public static function duplicada(int $estudianteId, int $cursoId): ?array
    {
        return Database::uno(
            'SELECT id, codigo, estado FROM matriculas
              WHERE estudiante_id = :estudiante AND curso_id = :curso
              ORDER BY id DESC LIMIT 1',
            [':estudiante' => $estudianteId, ':curso' => $cursoId]
        );
    }

    /** Listado del panel administrativo con busqueda y filtro por estado. */
    public static function listar(string $busqueda = '', string $estado = '', int $limite = 100): array
    {
        $sql        = self::SELECT_COMPLETO . ' WHERE 1 = 1';
        $parametros = [];

        if ($busqueda !== '') {
            // Cada marcador debe ser unico: PDO con consultas nativas no permite repetirlos.
            $sql .= ' AND (m.codigo LIKE :b1 OR e.dni LIKE :b2
                           OR CONCAT_WS(0x20, e.nombres, e.apellidos) LIKE :b3
                           OR e.email LIKE :b4)';
            $comodin = '%' . $busqueda . '%';
            $parametros[':b1'] = $comodin;
            $parametros[':b2'] = $comodin;
            $parametros[':b3'] = $comodin;
            $parametros[':b4'] = $comodin;
        }

        if ($estado !== '' && array_key_exists($estado, ESTADOS_MATRICULA)) {
            $sql .= ' AND m.estado = :estado';
            $parametros[':estado'] = $estado;
        }

        $limite = max(10, min($limite, 500));

        return Database::todos($sql . " ORDER BY m.creado_en DESC LIMIT {$limite}", $parametros);
    }

    /** Matriculas anteriores del mismo estudiante (historial del alumno recurrente). */
    public static function porDni(string $dni): array
    {
        return Database::todos(self::SELECT_COMPLETO . ' WHERE e.dni = :dni ORDER BY m.creado_en DESC', [':dni' => $dni]);
    }

    /** Cambia el estado y deja constancia en el historial. */
    public static function cambiarEstado(int $id, string $nuevoEstado, string $observacion, ?int $usuarioId): bool
    {
        if (!array_key_exists($nuevoEstado, ESTADOS_MATRICULA)) {
            return false;
        }

        $actual = Database::uno('SELECT estado FROM matriculas WHERE id = :id LIMIT 1', [':id' => $id]);
        if ($actual === null) {
            return false;
        }

        $pdo = Database::conexion();
        $pdo->beginTransaction();

        try {
            Database::ejecutar(
                'UPDATE matriculas SET estado = :estado, observaciones = :observacion, actualizado_en = NOW() WHERE id = :id',
                [':estado' => $nuevoEstado, ':observacion' => $observacion, ':id' => $id]
            );

            Database::ejecutar(
                'INSERT INTO historial_estados (matricula_id, estado_anterior, estado_nuevo, observacion, usuario_id)
                 VALUES (:matricula, :anterior, :nuevo, :observacion, :usuario)',
                [
                    ':matricula'   => $id,
                    ':anterior'    => $actual['estado'],
                    ':nuevo'       => $nuevoEstado,
                    ':observacion' => $observacion !== '' ? $observacion : 'Actualizacion de estado.',
                    ':usuario'     => $usuarioId,
                ]
            );

            // El estado del pago acompana al estado de la matricula
            if ($nuevoEstado === 'pago_observado') {
                Database::ejecutar("UPDATE pagos SET estado = 'observado' WHERE matricula_id = :id", [':id' => $id]);
            } elseif (in_array($nuevoEstado, ['confirmado', 'acceso_enviado'], true)) {
                Database::ejecutar("UPDATE pagos SET estado = 'validado' WHERE matricula_id = :id", [':id' => $id]);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return true;
    }

    /** Indicadores del dashboard. */
    public static function estadisticas(): array
    {
        $porEstado = [];
        foreach (Database::todos('SELECT estado, COUNT(*) AS total FROM matriculas GROUP BY estado') as $fila) {
            $porEstado[$fila['estado']] = (int) $fila['total'];
        }

        foreach (array_keys(ESTADOS_MATRICULA) as $estado) {
            $porEstado[$estado] = $porEstado[$estado] ?? 0;
        }

        return [
            'total'          => (int) Database::valor('SELECT COUNT(*) FROM matriculas'),
            'hoy'            => (int) Database::valor('SELECT COUNT(*) FROM matriculas WHERE DATE(creado_en) = CURDATE()'),
            'pendientes'     => $porEstado['recibido'] + $porEstado['en_revision'] + $porEstado['pago_observado'],
            'confirmadas'    => $porEstado['confirmado'] + $porEstado['acceso_enviado'],
            'por_estado'     => $porEstado,
            'cursos_activos' => (int) Database::valor('SELECT COUNT(*) FROM cursos WHERE activo = 1'),
            'estudiantes'    => (int) Database::valor('SELECT COUNT(*) FROM estudiantes'),
            'recaudado'      => (float) Database::valor(
                "SELECT COALESCE(SUM(p.monto), 0) FROM pagos p
                   INNER JOIN matriculas m ON m.id = p.matricula_id
                  WHERE p.estado = 'validado'"
            ),
            'por_curso'      => Database::todos(
                'SELECT c.nombre, COUNT(m.id) AS total
                   FROM cursos c LEFT JOIN matriculas m ON m.curso_id = c.id
                  GROUP BY c.id, c.nombre ORDER BY total DESC, c.nombre ASC LIMIT 6'
            ),
        ];
    }

    public static function ultimas(int $limite = 5): array
    {
        $limite = max(1, min($limite, 20));
        return Database::todos(self::SELECT_COMPLETO . " ORDER BY m.creado_en DESC LIMIT {$limite}");
    }
}
