<?php
declare(strict_types=1);

/**
 * Controlador base: se encarga de renderizar vistas dentro de un layout.
 */
abstract class Controller
{
    /** Renderiza una vista publica dentro del layout principal. */
    protected function vista(string $vista, array $datos = [], string $layout = 'principal'): void
    {
        $this->render($vista, $datos, $layout);
    }

    /** Renderiza una vista del panel administrativo. */
    protected function vistaAdmin(string $vista, array $datos = []): void
    {
        $this->render($vista, $datos, 'admin');
    }

    /** Renderiza una vista sin layout (por ejemplo, la constancia imprimible). */
    protected function vistaLimpia(string $vista, array $datos = []): void
    {
        $this->render($vista, $datos, null);
    }

    private function render(string $vista, array $datos, ?string $layout): void
    {
        $archivo = dirname(__DIR__) . '/views/' . str_replace('.', '/', $vista) . '.php';
        if (!is_file($archivo)) {
            http_response_code(500);
            exit('Vista no encontrada: ' . e($vista));
        }

        extract($datos, EXTR_SKIP);

        ob_start();
        require $archivo;
        $contenido = ob_get_clean();

        if ($layout === null) {
            echo $contenido;
            return;
        }

        $titulo = $datos['titulo'] ?? APP_NAME;
        require dirname(__DIR__) . '/views/layouts/' . $layout . '.php';
    }

    /** Pagina 404 estandar. */
    protected function noEncontrado(string $mensaje = 'La pagina solicitada no existe.'): void
    {
        http_response_code(404);
        $this->vista('errores.404', ['titulo' => 'Pagina no encontrada', 'mensaje' => $mensaje]);
        exit;
    }

    /** Devuelve true si la peticion actual es POST. */
    protected function esPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** Obtiene un valor del POST ya limpiado. */
    protected function entrada(string $campo, string $defecto = ''): string
    {
        return limpiar($_POST[$campo] ?? $defecto);
    }
}
