<?php
declare(strict_types=1);

/**
 * Panel administrativo. Todas las acciones exigen sesion iniciada.
 */
final class AdminController extends Controller
{
    public function __construct()
    {
        Auth::requerir();
    }

    public function dashboard(): void
    {
        $this->vistaAdmin('admin.dashboard', [
            'titulo'        => 'Panel administrativo',
            'stats'         => Matricula::estadisticas(),
            'ultimas'       => Matricula::ultimas(6),
            'movimientos'   => Historial::recientes(8),
        ]);
    }

    public function matriculas(): void
    {
        $busqueda = limpiar($_GET['q'] ?? '');
        $estado   = limpiar($_GET['estado'] ?? '');

        $this->vistaAdmin('admin.matriculas', [
            'titulo'     => 'Matriculas registradas',
            'matriculas' => Matricula::listar($busqueda, $estado),
            'busqueda'   => $busqueda,
            'estado'     => $estado,
        ]);
    }

    public function matricula(): void
    {
        $id        = (int) ($_GET['id'] ?? 0);
        $matricula = $id > 0 ? Matricula::buscarPorId($id) : null;

        if ($matricula === null) {
            $this->noEncontrado('La matricula solicitada no existe.');
        }

        $this->vistaAdmin('admin.matricula', [
            'titulo'     => 'Matricula ' . $matricula['codigo'],
            'matricula'  => $matricula,
            'pagos'      => Pago::porMatricula((int) $matricula['id']),
            'historial'  => Historial::porMatricula((int) $matricula['id']),
            'anteriores' => Matricula::porDni((string) $matricula['dni']),
        ]);
    }

    /** Actualiza el estado de una matricula y registra la observacion administrativa. */
    public function actualizarEstado(): void
    {
        if (!$this->esPost()) {
            redirigir('admin.matriculas');
        }
        csrf_verificar();

        $id          = (int) ($_POST['id'] ?? 0);
        $estado      = limpiar($_POST['estado'] ?? '');
        $observacion = mb_substr(limpiar($_POST['observacion'] ?? ''), 0, 500);

        $matricula = $id > 0 ? Matricula::buscarPorId($id) : null;
        if ($matricula === null) {
            flash('error', 'No se encontro la matricula indicada.');
            redirigir('admin.matriculas');
        }

        if (!array_key_exists($estado, ESTADOS_MATRICULA)) {
            flash('error', 'El estado seleccionado no es valido.');
            redirigir('admin.matricula', ['id' => $id]);
        }

        if ($estado === 'pago_observado' && $observacion === '') {
            flash('error', 'Para observar un pago debes escribir el motivo en el campo de observaciones.');
            redirigir('admin.matricula', ['id' => $id]);
        }

        Matricula::cambiarEstado($id, $estado, $observacion, Auth::id());

        flash('exito', 'La matricula ' . $matricula['codigo'] . ' paso al estado "' . estado_nombre($estado) . '".');
        redirigir('admin.matricula', ['id' => $id]);
    }

    /** Entrega el comprobante al administrador sin exponerlo publicamente. */
    public function comprobante(): void
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $pago = $id > 0 ? Pago::buscarPorId($id) : null;

        if ($pago === null || empty($pago['comprobante_archivo'])) {
            $this->noEncontrado('El comprobante solicitado no existe.');
        }

        $ruta = Archivo::ruta((string) $pago['comprobante_archivo']);
        if (!is_file($ruta)) {
            $this->noEncontrado('El archivo del comprobante ya no esta disponible en el servidor.');
        }

        $mime = in_array((string) $pago['comprobante_mime'], UPLOAD_MIME_PERMITIDOS, true)
            ? (string) $pago['comprobante_mime']
            : 'application/octet-stream';

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($ruta));
        header('Content-Disposition: inline; filename="comprobante-' . $pago['matricula_codigo'] . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($ruta);
        exit;
    }

    public function historial(): void
    {
        $this->vistaAdmin('admin.historial', [
            'titulo'      => 'Historial de cambios',
            'movimientos' => Historial::recientes(100),
        ]);
    }

    // ---------------- Gestion de cursos ----------------

    public function cursos(): void
    {
        $this->vistaAdmin('admin.cursos', [
            'titulo' => 'Gestion de cursos',
            'cursos' => Curso::todos(),
        ]);
    }

    public function cursoFormulario(): void
    {
        $id    = (int) ($_GET['id'] ?? 0);
        $curso = $id > 0 ? Curso::buscarPorId($id) : null;

        if ($id > 0 && $curso === null) {
            $this->noEncontrado('El curso que intentas editar no existe.');
        }

        $this->vistaAdmin('admin.curso_formulario', [
            'titulo'      => $curso ? 'Editar curso' : 'Nuevo curso',
            'curso'       => $curso,
            'modalidades' => Curso::modalidades(),
            'errores'     => errores_formulario(),
        ]);

        limpiar_viejo();
    }

    public function cursoGuardar(): void
    {
        if (!$this->esPost()) {
            redirigir('admin.cursos');
        }
        csrf_verificar();

        $id = (int) ($_POST['id'] ?? 0);

        $datos = [
            'codigo'         => strtoupper($this->entrada('codigo')),
            'nombre'         => $this->entrada('nombre'),
            'descripcion'    => mb_substr(trim((string) ($_POST['descripcion'] ?? '')), 0, 1000),
            'docente'        => $this->entrada('docente'),
            'modalidad'      => $this->entrada('modalidad'),
            'duracion_horas' => (int) ($_POST['duracion_horas'] ?? 0),
            'duracion_texto' => $this->entrada('duracion_texto'),
            'horario'        => $this->entrada('horario'),
            'precio'         => (float) str_replace(',', '.', $this->entrada('precio')),
            'certificacion'  => $this->entrada('certificacion'),
            'destacado'      => isset($_POST['destacado']) ? 1 : 0,
            'activo'         => isset($_POST['activo']) ? 1 : 0,
        ];

        $v = new Validador();
        $v->requerido('codigo', $datos['codigo'], 'codigo')
          ->longitud('codigo', $datos['codigo'], 3, 20, 'codigo')
          ->requerido('nombre', $datos['nombre'], 'nombre')
          ->longitud('nombre', $datos['nombre'], 5, 150, 'nombre')
          ->requerido('descripcion', $datos['descripcion'], 'descripcion')
          ->requerido('docente', $datos['docente'], 'docente')
          ->requerido('modalidad', $datos['modalidad'], 'modalidad')
          ->requerido('duracion_texto', $datos['duracion_texto'], 'duracion')
          ->requerido('certificacion', $datos['certificacion'], 'certificacion')
          ->entero('duracion_horas', $datos['duracion_horas'], 'horas academicas')
          ->monto('precio', $datos['precio'], 'precio');

        if (!in_array($datos['modalidad'], Curso::modalidades(), true)) {
            $v->agregar('modalidad', 'Selecciona una modalidad valida.');
        }

        if ($datos['codigo'] !== '' && Curso::codigoDuplicado($datos['codigo'], $id > 0 ? $id : null)) {
            $v->agregar('codigo', 'Ya existe otro curso con ese codigo.');
        }

        if ($v->hayErrores()) {
            guardar_errores($v->errores());
            guardar_viejo($datos);
            flash('error', 'Revisa los datos del curso.');
            redirigir('admin.curso', $id > 0 ? ['id' => $id] : []);
        }

        if ($id > 0) {
            Curso::actualizar($id, $datos);
            flash('exito', 'Curso actualizado correctamente.');
        } else {
            Curso::crear($datos);
            flash('exito', 'Curso registrado correctamente.');
        }

        limpiar_viejo();
        redirigir('admin.cursos');
    }
}
