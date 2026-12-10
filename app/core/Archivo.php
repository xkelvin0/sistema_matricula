<?php
declare(strict_types=1);

/**
 * Validacion y almacenamiento seguro de los comprobantes de pago.
 * - Verifica errores de subida, tamano, extension y tipo MIME real.
 * - Genera un nombre aleatorio: el nombre original nunca llega al disco.
 */
final class Archivo
{
    /**
     * @return array{ok:bool, error:?string, nombre:?string, original:?string, mime:?string, peso:?int}
     */
    public static function guardarComprobante(array $archivo): array
    {
        $resultado = ['ok' => false, 'error' => null, 'nombre' => null, 'original' => null, 'mime' => null, 'peso' => null];

        if (!isset($archivo['error']) || is_array($archivo['error'])) {
            $resultado['error'] = 'No se recibio un archivo valido.';
            return $resultado;
        }

        switch ($archivo['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                $resultado['error'] = 'Debes adjuntar el comprobante de pago.';
                return $resultado;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $resultado['error'] = 'El archivo supera el tamano maximo permitido (3 MB).';
                return $resultado;
            default:
                $resultado['error'] = 'Ocurrio un error al subir el archivo. Intentalo nuevamente.';
                return $resultado;
        }

        if (!is_uploaded_file($archivo['tmp_name'])) {
            $resultado['error'] = 'El archivo no se pudo procesar.';
            return $resultado;
        }

        $peso = (int) $archivo['size'];
        if ($peso <= 0) {
            $resultado['error'] = 'El archivo esta vacio.';
            return $resultado;
        }
        if ($peso > UPLOAD_MAX_BYTES) {
            $resultado['error'] = 'El comprobante no debe pesar mas de 3 MB.';
            return $resultado;
        }

        $original  = (string) $archivo['name'];
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if (!in_array($extension, UPLOAD_EXT_PERMITIDAS, true)) {
            $resultado['error'] = 'Formato no permitido. Adjunta una imagen JPG o PNG, o un archivo PDF.';
            return $resultado;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = (string) $finfo->file($archivo['tmp_name']);
        if (!in_array($mime, UPLOAD_MIME_PERMITIDOS, true)) {
            $resultado['error'] = 'El contenido del archivo no corresponde a una imagen JPG/PNG ni a un PDF.';
            return $resultado;
        }

        // Coherencia entre extension y contenido real
        $equivalencias = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
        if ($equivalencias[$extension] !== $mime) {
            $resultado['error'] = 'La extension del archivo no coincide con su contenido.';
            return $resultado;
        }

        if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0775, true) && !is_dir(UPLOAD_DIR)) {
            $resultado['error'] = 'No se pudo crear la carpeta de comprobantes en el servidor.';
            return $resultado;
        }

        $nombreSeguro = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $destino      = UPLOAD_DIR . DIRECTORY_SEPARATOR . $nombreSeguro;

        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            $resultado['error'] = 'No se pudo guardar el comprobante en el servidor.';
            return $resultado;
        }

        @chmod($destino, 0644);

        return [
            'ok'       => true,
            'error'    => null,
            'nombre'   => $nombreSeguro,
            'original' => mb_substr(preg_replace('/[^\w\s.\-]/u', '', $original) ?? 'comprobante', 0, 120),
            'mime'     => $mime,
            'peso'     => $peso,
        ];
    }

    public static function ruta(string $nombre): string
    {
        return UPLOAD_DIR . DIRECTORY_SEPARATOR . basename($nombre);
    }

    public static function eliminar(?string $nombre): void
    {
        if ($nombre && is_file(self::ruta($nombre))) {
            @unlink(self::ruta($nombre));
        }
    }
}
