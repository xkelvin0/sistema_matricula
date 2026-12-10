<?php
declare(strict_types=1);

final class SeguimientoController extends Controller
{
    public function consultar(): void
    {
        $codigo    = strtoupper(limpiar($_GET['codigo'] ?? ($_POST['codigo'] ?? '')));
        $matricula = null;
        $historial = [];
        $pagos     = [];

        if ($this->esPost()) {
            csrf_verificar();
        }

        if ($codigo !== '') {
            $matricula = Matricula::buscarPorCodigo($codigo);

            if ($matricula === null) {
                flash('error', 'No encontramos ninguna matricula con el codigo ' . $codigo . '. Verifica e intenta de nuevo.');
            } else {
                $historial = Historial::porMatricula((int) $matricula['id']);
                $pagos     = Pago::porMatricula((int) $matricula['id']);
            }
        }

        $this->vista('seguimiento.consultar', [
            'titulo'    => 'Seguimiento de matricula',
            'codigo'    => $codigo,
            'matricula' => $matricula,
            'historial' => $historial,
            'pagos'     => $pagos,
        ]);
    }
}
