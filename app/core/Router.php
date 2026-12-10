<?php
declare(strict_types=1);

/**
 * Enrutador simple basado en el parametro ?r= (compatible con cualquier XAMPP,
 * sin depender de mod_rewrite).
 */
final class Router
{
    private array $rutas = [];

    public function registrar(string $nombre, string $controlador, string $metodo): void
    {
        $this->rutas[$nombre] = [$controlador, $metodo];
    }

    public function despachar(string $ruta): void
    {
        $ruta = $ruta === '' ? 'home' : $ruta;

        if (!isset($this->rutas[$ruta])) {
            http_response_code(404);
            $controlador = new ErrorController();
            $controlador->noEncontrada();
            return;
        }

        [$clase, $metodo] = $this->rutas[$ruta];

        if (!class_exists($clase) || !method_exists($clase, $metodo)) {
            http_response_code(500);
            exit('Controlador no disponible: ' . e($clase . '::' . $metodo));
        }

        (new $clase())->{$metodo}();
    }

    public function rutas(): array
    {
        return $this->rutas;
    }
}
