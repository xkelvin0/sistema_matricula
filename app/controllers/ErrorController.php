<?php
declare(strict_types=1);

final class ErrorController extends Controller
{
    public function noEncontrada(): void
    {
        http_response_code(404);
        $this->vista('errores.404', [
            'titulo'  => 'Pagina no encontrada',
            'mensaje' => 'La pagina que buscas no existe o fue movida.',
        ]);
    }
}
