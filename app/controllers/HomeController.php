<?php
declare(strict_types=1);

final class HomeController extends Controller
{
    public function indice(): void
    {
        $this->vista('home.indice', [
            'titulo'      => APP_NAME . ' - Inicio',
            'destacados'  => Curso::destacados(3),
            'totalCursos' => count(Curso::activos()),
        ]);
    }
}
