<?php
declare(strict_types=1);

final class Curso
{
    public static function activos(): array
    {
        return Database::todos(
            'SELECT * FROM cursos WHERE activo = 1 ORDER BY destacado DESC, nombre ASC'
        );
    }

    public static function destacados(int $limite = 3): array
    {
        $limite = max(1, min($limite, 12));
        return Database::todos(
            "SELECT * FROM cursos WHERE activo = 1 AND destacado = 1 ORDER BY nombre ASC LIMIT {$limite}"
        );
    }

    public static function todos(): array
    {
        return Database::todos('SELECT * FROM cursos ORDER BY activo DESC, nombre ASC');
    }

    public static function buscarPorId(int $id, bool $soloActivos = false): ?array
    {
        $sql = 'SELECT * FROM cursos WHERE id = :id';
        if ($soloActivos) {
            $sql .= ' AND activo = 1';
        }
        return Database::uno($sql . ' LIMIT 1', [':id' => $id]);
    }

    public static function filtrar(string $texto = '', string $modalidad = ''): array
    {
        $sql        = 'SELECT * FROM cursos WHERE activo = 1';
        $parametros = [];

        if ($texto !== '') {
            // Cada marcador debe ser unico: PDO con consultas nativas no permite repetirlos.
            $sql .= ' AND (nombre LIKE :texto1 OR descripcion LIKE :texto2 OR docente LIKE :texto3)';
            $parametros[':texto1'] = '%' . $texto . '%';
            $parametros[':texto2'] = '%' . $texto . '%';
            $parametros[':texto3'] = '%' . $texto . '%';
        }
        if ($modalidad !== '') {
            $sql .= ' AND modalidad = :modalidad';
            $parametros[':modalidad'] = $modalidad;
        }

        return Database::todos($sql . ' ORDER BY destacado DESC, nombre ASC', $parametros);
    }

    public static function modalidades(): array
    {
        return ['Virtual en vivo', 'Virtual grabado', 'Semipresencial'];
    }

    public static function crear(array $d): int
    {
        Database::ejecutar(
            'INSERT INTO cursos (codigo, nombre, descripcion, docente, modalidad, duracion_horas, duracion_texto,
                                 horario, precio, certificacion, destacado, activo)
             VALUES (:codigo, :nombre, :descripcion, :docente, :modalidad, :duracion_horas, :duracion_texto,
                     :horario, :precio, :certificacion, :destacado, :activo)',
            [
                ':codigo'         => $d['codigo'],
                ':nombre'         => $d['nombre'],
                ':descripcion'    => $d['descripcion'],
                ':docente'        => $d['docente'],
                ':modalidad'      => $d['modalidad'],
                ':duracion_horas' => $d['duracion_horas'],
                ':duracion_texto' => $d['duracion_texto'],
                ':horario'        => $d['horario'],
                ':precio'         => $d['precio'],
                ':certificacion'  => $d['certificacion'],
                ':destacado'      => $d['destacado'],
                ':activo'         => $d['activo'],
            ]
        );
        return Database::ultimoId();
    }

    public static function actualizar(int $id, array $d): void
    {
        Database::ejecutar(
            'UPDATE cursos SET codigo = :codigo, nombre = :nombre, descripcion = :descripcion, docente = :docente,
                    modalidad = :modalidad, duracion_horas = :duracion_horas, duracion_texto = :duracion_texto,
                    horario = :horario, precio = :precio, certificacion = :certificacion,
                    destacado = :destacado, activo = :activo
             WHERE id = :id',
            [
                ':codigo'         => $d['codigo'],
                ':nombre'         => $d['nombre'],
                ':descripcion'    => $d['descripcion'],
                ':docente'        => $d['docente'],
                ':modalidad'      => $d['modalidad'],
                ':duracion_horas' => $d['duracion_horas'],
                ':duracion_texto' => $d['duracion_texto'],
                ':horario'        => $d['horario'],
                ':precio'         => $d['precio'],
                ':certificacion'  => $d['certificacion'],
                ':destacado'      => $d['destacado'],
                ':activo'         => $d['activo'],
                ':id'             => $id,
            ]
        );
    }

    public static function codigoDuplicado(string $codigo, ?int $excepto = null): bool
    {
        $sql        = 'SELECT COUNT(*) FROM cursos WHERE codigo = :codigo';
        $parametros = [':codigo' => $codigo];
        if ($excepto !== null) {
            $sql .= ' AND id <> :id';
            $parametros[':id'] = $excepto;
        }
        return (int) Database::valor($sql, $parametros) > 0;
    }

    public static function matriculasDelCurso(int $id): int
    {
        return (int) Database::valor('SELECT COUNT(*) FROM matriculas WHERE curso_id = :id', [':id' => $id]);
    }
}
