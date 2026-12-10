<?php
declare(strict_types=1);

/**
 * Validaciones de servidor. Nunca se confia solo en las validaciones de JavaScript.
 */
final class Validador
{
    private array $errores = [];

    public function requerido(string $campo, ?string $valor, string $etiqueta): self
    {
        if (limpiar($valor) === '') {
            $this->agregar($campo, "El campo {$etiqueta} es obligatorio.");
        }
        return $this;
    }

    public function longitud(string $campo, ?string $valor, int $min, int $max, string $etiqueta): self
    {
        $largo = mb_strlen(limpiar($valor));
        if ($largo > 0 && ($largo < $min || $largo > $max)) {
            $this->agregar($campo, "El campo {$etiqueta} debe tener entre {$min} y {$max} caracteres.");
        }
        return $this;
    }

    public function soloLetras(string $campo, ?string $valor, string $etiqueta): self
    {
        $valor = limpiar($valor);
        if ($valor !== '' && !preg_match("/^[\p{L}\p{M}' .-]+$/u", $valor)) {
            $this->agregar($campo, "El campo {$etiqueta} solo admite letras y espacios.");
        }
        return $this;
    }

    public function dni(string $campo, ?string $valor): self
    {
        $valor = limpiar($valor);
        if ($valor !== '' && !preg_match('/^[0-9]{8}$/', $valor)) {
            $this->agregar($campo, 'El DNI debe tener exactamente 8 digitos numericos.');
        }
        return $this;
    }

    public function email(string $campo, ?string $valor): self
    {
        $valor = limpiar($valor);
        if ($valor !== '' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            $this->agregar($campo, 'El correo electronico no tiene un formato valido.');
        }
        return $this;
    }

    public function celular(string $campo, ?string $valor): self
    {
        $valor = limpiar($valor);
        if ($valor !== '' && !preg_match('/^9[0-9]{8}$/', $valor)) {
            $this->agregar($campo, 'El celular debe tener 9 digitos y empezar con 9.');
        }
        return $this;
    }

    public function iguales(string $campo, ?string $a, ?string $b, string $mensaje): self
    {
        if (limpiar($a) !== '' && mb_strtolower(limpiar($a)) !== mb_strtolower(limpiar($b))) {
            $this->agregar($campo, $mensaje);
        }
        return $this;
    }

    public function entero(string $campo, $valor, string $etiqueta, int $min = 1): self
    {
        if (!is_numeric($valor) || (int) $valor < $min) {
            $this->agregar($campo, "Selecciona un valor valido para {$etiqueta}.");
        }
        return $this;
    }

    public function monto(string $campo, $valor, string $etiqueta): self
    {
        if (!is_numeric($valor) || (float) $valor <= 0) {
            $this->agregar($campo, "El {$etiqueta} debe ser un numero mayor que cero.");
        }
        return $this;
    }

    public function agregar(string $campo, string $mensaje): self
    {
        if (!isset($this->errores[$campo])) {
            $this->errores[$campo] = $mensaje;
        }
        return $this;
    }

    public function hayErrores(): bool
    {
        return $this->errores !== [];
    }

    public function errores(): array
    {
        return $this->errores;
    }
}
