<?php
declare(strict_types=1);

final class CursoController extends Controller
{
    public function catalogo(): void
    {
        $texto     = limpiar($_GET['q'] ?? '');
        $modalidad = limpiar($_GET['modalidad'] ?? '');

        $this->vista('cursos.catalogo', [
            'titulo'      => 'Catalogo de cursos',
            'cursos'      => Curso::filtrar($texto, $modalidad),
            'texto'       => $texto,
            'modalidad'   => $modalidad,
            'modalidades' => Curso::modalidades(),
        ]);
    }

    public function detalle(): void
    {
        $id    = (int) ($_GET['id'] ?? 0);
        $curso = Curso::buscarPorId($id, true);

        if ($curso === null) {
            $this->noEncontrado('El curso solicitado no esta disponible.');
        }

        $this->vista('cursos.detalle', [
            'titulo' => $curso['nombre'],
            'curso'  => $curso,
        ]);
    }
}
