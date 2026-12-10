<?php
declare(strict_types=1);

/**
 * Flujo completo del estudiante: datos -> pago -> confirmacion.
 */
final class MatriculaController extends Controller
{
    /** Paso 1: formulario de datos del participante. */
    public function formulario(): void
    {
        $cursoId = (int) ($_GET['curso'] ?? 0);
        $curso   = $cursoId > 0 ? Curso::buscarPorId($cursoId, true) : null;
        $cursos  = Curso::activos();

        if ($cursos === []) {
            flash('error', 'Por el momento no hay cursos disponibles para matricula.');
            redirigir('cursos');
        }

        $this->vista('matricula.formulario', [
            'titulo'      => 'Registro de matricula',
            'curso'       => $curso,
            'cursos'      => $cursos,
            'errores'     => errores_formulario(),
            'paso'        => 1,
        ]);

        limpiar_viejo();
    }

    /** Paso 1 (POST): valida los datos, crea el estudiante y la matricula. */
    public function guardar(): void
    {
        if (!$this->esPost()) {
            redirigir('matricula');
        }
        csrf_verificar();

        $datos = [
            'nombres'   => $this->entrada('nombres'),
            'apellidos' => $this->entrada('apellidos'),
            'dni'       => $this->entrada('dni'),
            'email'     => mb_strtolower($this->entrada('email')),
            'email2'    => mb_strtolower($this->entrada('email2')),
            'celular'   => $this->entrada('celular'),
            'curso_id'  => (int) ($_POST['curso_id'] ?? 0),
        ];

        $v = new Validador();
        $v->requerido('nombres', $datos['nombres'], 'nombres')
          ->longitud('nombres', $datos['nombres'], 2, 80, 'nombres')
          ->soloLetras('nombres', $datos['nombres'], 'nombres')
          ->requerido('apellidos', $datos['apellidos'], 'apellidos')
          ->longitud('apellidos', $datos['apellidos'], 2, 80, 'apellidos')
          ->soloLetras('apellidos', $datos['apellidos'], 'apellidos')
          ->requerido('dni', $datos['dni'], 'DNI')
          ->dni('dni', $datos['dni'])
          ->requerido('email', $datos['email'], 'correo electronico')
          ->email('email', $datos['email'])
          ->requerido('email2', $datos['email2'], 'confirmacion de correo')
          ->iguales('email2', $datos['email'], $datos['email2'], 'Los correos electronicos no coinciden.')
          ->requerido('celular', $datos['celular'], 'celular')
          ->celular('celular', $datos['celular'])
          ->entero('curso_id', $datos['curso_id'], 'curso');

        $curso = $datos['curso_id'] > 0 ? Curso::buscarPorId($datos['curso_id'], true) : null;
        if ($curso === null) {
            $v->agregar('curso_id', 'Selecciona un curso disponible del catalogo.');
        }

        if ($v->hayErrores()) {
            guardar_errores($v->errores());
            guardar_viejo($datos);
            flash('error', 'Revisa los campos marcados en el formulario.');
            redirigir('matricula', ['curso' => $datos['curso_id']]);
        }

        $estudianteId = Estudiante::registrarOActualizar($datos);

        $duplicada = Matricula::duplicada($estudianteId, (int) $curso['id']);
        if ($duplicada !== null) {
            flash('error', 'Ya tienes una solicitud registrada para este curso con el codigo '
                . $duplicada['codigo'] . '. Consulta su estado en el seguimiento.');
            redirigir('seguimiento', ['codigo' => $duplicada['codigo']]);
        }

        $matricula = Matricula::crear($estudianteId, (int) $curso['id'], (float) $curso['precio']);

        $_SESSION['matricula_activa'] = $matricula['codigo'];
        limpiar_viejo();

        flash('exito', 'Registro recibido. Tu codigo de matricula es ' . $matricula['codigo'] . '.');
        redirigir('matricula.pago', ['codigo' => $matricula['codigo']]);
    }

    /** Paso 2: registro del pago y carga del comprobante. */
    public function pago(): void
    {
        $matricula = $this->matriculaDeSesion();

        $this->vista('matricula.pago', [
            'titulo'   => 'Registro de pago',
            'matricula'=> $matricula,
            'metodos'  => MetodoPago::activos(),
            'errores'  => errores_formulario(),
            'paso'     => 2,
        ]);

        limpiar_viejo();
    }

    /** Paso 2 (POST): valida el pago, guarda el comprobante y lo asocia a la matricula. */
    public function guardarPago(): void
    {
        if (!$this->esPost()) {
            redirigir('seguimiento');
        }
        csrf_verificar();

        $matricula = $this->matriculaDeSesion();

        $metodoId  = (int) ($_POST['metodo_pago_id'] ?? 0);
        $monto     = str_replace(',', '.', $this->entrada('monto'));
        $operacion = $this->entrada('numero_operacion');
        $fecha     = $this->entrada('fecha_pago');

        $v = new Validador();
        $v->entero('metodo_pago_id', $metodoId, 'medio de pago')
          ->monto('monto', $monto, 'monto pagado')
          ->requerido('numero_operacion', $operacion, 'numero de operacion')
          ->longitud('numero_operacion', $operacion, 4, 40, 'numero de operacion')
          ->requerido('fecha_pago', $fecha, 'fecha del pago');

        $metodo = $metodoId > 0 ? MetodoPago::buscarPorId($metodoId) : null;
        if ($metodo === null) {
            $v->agregar('metodo_pago_id', 'Selecciona un medio de pago habilitado.');
        }

        if ($fecha !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            $v->agregar('fecha_pago', 'La fecha del pago no es valida.');
        } elseif ($fecha !== '' && strtotime($fecha) > strtotime('today 23:59:59')) {
            $v->agregar('fecha_pago', 'La fecha del pago no puede ser futura.');
        }

        $archivo = ['ok' => false, 'error' => 'Debes adjuntar el comprobante de pago.'];
        if (isset($_FILES['comprobante'])) {
            $archivo = Archivo::guardarComprobante($_FILES['comprobante']);
            if (!$archivo['ok']) {
                $v->agregar('comprobante', (string) $archivo['error']);
            }
        } else {
            $v->agregar('comprobante', 'Debes adjuntar el comprobante de pago.');
        }

        if ($v->hayErrores()) {
            if (!empty($archivo['ok'])) {
                Archivo::eliminar($archivo['nombre']);
            }
            guardar_errores($v->errores());
            guardar_viejo(['monto' => $monto, 'numero_operacion' => $operacion, 'fecha_pago' => $fecha,
                           'metodo_pago_id' => (string) $metodoId]);
            flash('error', 'No se pudo registrar el pago. Revisa los datos marcados.');
            redirigir('matricula.pago', ['codigo' => $matricula['codigo']]);
        }

        Pago::registrar([
            'matricula_id'         => (int) $matricula['id'],
            'metodo_pago_id'       => (int) $metodo['id'],
            'monto'                => (float) $monto,
            'numero_operacion'     => $operacion,
            'fecha_pago'           => $fecha,
            'comprobante_archivo'  => $archivo['nombre'],
            'comprobante_original' => $archivo['original'],
            'comprobante_mime'     => $archivo['mime'],
            'comprobante_peso'     => $archivo['peso'],
        ]);

        Matricula::cambiarEstado(
            (int) $matricula['id'],
            'en_revision',
            'Comprobante recibido. Pago en proceso de validacion por el area administrativa.',
            null
        );

        limpiar_viejo();
        flash('exito', 'Recibimos tu comprobante. Tu matricula pasa a revision.');
        redirigir('matricula.confirmacion', ['codigo' => $matricula['codigo']]);
    }

    /** Paso 3: confirmacion de recepcion. */
    public function confirmacion(): void
    {
        $matricula = $this->matriculaDeSesion();

        $this->vista('matricula.confirmacion', [
            'titulo'    => 'Matricula registrada',
            'matricula' => Matricula::buscarPorId((int) $matricula['id']),
            'pagos'     => Pago::porMatricula((int) $matricula['id']),
            'paso'      => 3,
        ]);
    }

    /** Constancia imprimible: solo disponible cuando el administrador confirma. */
    public function constancia(): void
    {
        $codigo    = limpiar($_GET['codigo'] ?? '');
        $matricula = $codigo !== '' ? Matricula::buscarPorCodigo($codigo) : null;

        if ($matricula === null) {
            $this->noEncontrado('No encontramos una matricula con ese codigo.');
        }

        if (!in_array($matricula['estado'], ['confirmado', 'acceso_enviado'], true)) {
            flash('error', 'La constancia estara disponible cuando el administrador confirme tu matricula.');
            redirigir('seguimiento', ['codigo' => $matricula['codigo']]);
        }

        $this->vistaLimpia('matricula.constancia', [
            'titulo'    => 'Constancia de matricula ' . $matricula['codigo'],
            'matricula' => $matricula,
            'pagos'     => Pago::porMatricula((int) $matricula['id']),
        ]);
    }

    /** Permite volver a registrar el pago cuando el administrador observo el comprobante. */
    public function reintentar(): void
    {
        if (!$this->esPost()) {
            redirigir('seguimiento');
        }
        csrf_verificar();

        $codigo = limpiar($_POST['codigo'] ?? '');
        $dni    = limpiar($_POST['dni'] ?? '');

        $matricula = $codigo !== '' ? Matricula::buscarPorCodigo($codigo) : null;

        if ($matricula === null || !hash_equals((string) $matricula['dni'], $dni)) {
            flash('error', 'El codigo y el DNI no coinciden con ninguna matricula registrada.');
            redirigir('seguimiento', ['codigo' => $codigo]);
        }

        if ($matricula['estado'] !== 'pago_observado') {
            flash('error', 'Tu matricula no requiere un nuevo registro de pago.');
            redirigir('seguimiento', ['codigo' => $matricula['codigo']]);
        }

        $_SESSION['matricula_activa'] = $matricula['codigo'];
        flash('info', 'Registra nuevamente tu pago con los datos corregidos.');
        redirigir('matricula.pago', ['codigo' => $matricula['codigo']]);
    }

    /**
     * Recupera la matricula en curso. El codigo debe coincidir con el de la sesion
     * para que nadie pueda registrar pagos de matriculas ajenas.
     */
    private function matriculaDeSesion(): array
    {
        $codigo  = limpiar($_GET['codigo'] ?? ($_POST['codigo'] ?? ''));
        $sesion  = $_SESSION['matricula_activa'] ?? '';

        if ($codigo === '' || $sesion === '' || !hash_equals((string) $sesion, $codigo)) {
            flash('error', 'Tu sesion de matricula expiro. Consulta el estado con tu codigo o inicia un nuevo registro.');
            redirigir('seguimiento');
        }

        $matricula = Matricula::buscarPorCodigo($codigo);
        if ($matricula === null) {
            flash('error', 'No encontramos la matricula indicada.');
            redirigir('seguimiento');
        }

        return $matricula;
    }
}
