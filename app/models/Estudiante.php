<?php
declare(strict_types=1);

final class Estudiante
{
    public static function buscarPorDni(string $dni): ?array
    {
        return Database::uno('SELECT * FROM estudiantes WHERE dni = :dni LIMIT 1', [':dni' => $dni]);
    }

    /** Crea el estudiante o actualiza sus datos de contacto si ya existe (alumno recurrente). */
    public static function registrarOActualizar(array $d): int
    {
        $existente = self::buscarPorDni($d['dni']);

        if ($existente !== null) {
            Database::ejecutar(
                'UPDATE estudiantes SET nombres = :nombres, apellidos = :apellidos, email = :email, celular = :celular
                 WHERE id = :id',
                [
                    ':nombres'   => $d['nombres'],
                    ':apellidos' => $d['apellidos'],
                    ':email'     => $d['email'],
                    ':celular'   => $d['celular'],
                    ':id'        => $existente['id'],
                ]
            );
            return (int) $existente['id'];
        }

        Database::ejecutar(
            'INSERT INTO estudiantes (dni, nombres, apellidos, email, celular)
             VALUES (:dni, :nombres, :apellidos, :email, :celular)',
            [
                ':dni'       => $d['dni'],
                ':nombres'   => $d['nombres'],
                ':apellidos' => $d['apellidos'],
                ':email'     => $d['email'],
                ':celular'   => $d['celular'],
            ]
        );
        return Database::ultimoId();
    }
}
