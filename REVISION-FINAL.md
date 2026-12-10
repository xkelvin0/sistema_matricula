# Revisión general del sistema

Documento de cierre exigido por el punto 10 del prompt maestro: revisión de errores,
seguridad, navegación y conexión con MySQL del sistema **Matrícula EJ Asistida**.

> **Alcance de esta revisión.** Se realizó por lectura y verificación estática del código,
> archivo por archivo. La máquina donde se desarrolló **no tiene PHP ni MySQL instalados**,
> por lo que no fue posible ejecutar `php -l` ni levantar el sistema. La verificación en
> ejecución corresponde al protocolo de pruebas P1 a P10 del README y del Anexo 28.

---

## 1. Revisión de errores

### 1.1 Errores encontrados y corregidos

| # | Dónde | Problema | Corrección aplicada |
|---|---|---|---|
| 1 | `app/models/Matricula.php` (`listar`) | El mismo marcador `:busqueda` se repetía cuatro veces en una sentencia. Con `PDO::ATTR_EMULATE_PREPARES = false` las consultas nativas **no admiten marcadores repetidos**: la búsqueda del panel habría fallado con el error HY093. | Se usan cuatro marcadores distintos (`:b1` a `:b4`) con el mismo valor. |
| 2 | `app/models/Curso.php` (`filtrar`) | Mismo problema con `:texto` repetido tres veces: el buscador del catálogo habría fallado. | Se usan `:texto1`, `:texto2` y `:texto3`. |
| 3 | `app/models/Matricula.php` | `CONCAT(e.nombres, " ", e.apellidos)` usaba comillas dobles, que con el modo SQL `ANSI_QUOTES` se interpretan como identificador y no como cadena. | Reemplazado por `CONCAT_WS(0x20, e.nombres, e.apellidos)`, válido en cualquier modo. |
| 4 | `public/instalar.php` | Literales SQL entre comillas dobles (`"admin"`) con el mismo riesgo. | El rol se envía como parámetro enlazado (`:rol`). |
| 5 | `app/core/helpers.php` (`limpiar`) | La firma `?string` provocaba un `TypeError` con `declare(strict_types=1)` si alguien enviaba un campo como arreglo (`nombres[]=x`). | La función acepta cualquier tipo y devuelve cadena vacía ante arreglos u objetos. |
| 6 | `app/views/admin/matricula.php` | Las matrículas de demostración del script SQL referencian comprobantes que no existen en disco: se mostraba una imagen rota. | La vista comprueba la existencia del archivo y muestra un aviso explicativo cuando falta. |

### 1.2 Verificaciones estáticas superadas

- **Balance estructural** en los 48 archivos PHP: llaves, paréntesis y sintaxis alternativa
  (`if/endif`, `foreach/endforeach`) equilibrados en todos los archivos.
- **Coincidencia de nombres**: las 15 vistas invocadas por los controladores existen con la
  ruta exacta; las 6 clases de modelo y las 7 de controlador coinciden con sus archivos.
- **Coincidencia con la base de datos**: las columnas usadas en los modelos corresponden
  una a una con las definidas en `database/matricula_ej.sql`.
- **Marcadores PDO**: todas las sentencias tienen tantos parámetros enlazados como
  marcadores, sin repeticiones.
- **Compatibilidad**: no se usan funciones posteriores a PHP 8.0. El SQL es compatible
  tanto con MySQL 8 como con MariaDB 10.4 o superior, que es lo que instala XAMPP.

---

## 2. Revisión de seguridad

| Amenaza | Control implementado | Dónde |
|---|---|---|
| Inyección SQL | Consultas preparadas con PDO, sin concatenar entrada del usuario. Los únicos valores interpolados son enteros acotados con `max()` y `min()` para `LIMIT`. | `app/core/Database.php` y los 6 modelos |
| XSS | Toda salida pasa por `e()` (`htmlspecialchars` con `ENT_QUOTES`). No se usa `echo` directo de datos del usuario. | Todas las vistas |
| CSRF | Token por sesión, incluido en los 7 formularios POST y verificado antes de procesar. | `csrf_campo()` / `csrf_verificar()` |
| Robo de sesión | `session_regenerate_id(true)` al iniciar sesión, cookie `HttpOnly`, `SameSite=Lax` y `use_strict_mode`. | `app/core/Auth.php`, `public/index.php` |
| Contraseñas | `password_hash()` con el algoritmo por defecto y `password_verify()`; rehash automático si cambia el algoritmo. | `app/core/Auth.php` |
| Acceso no autorizado al panel | `Auth::requerir()` en el constructor de `AdminController`: ninguna acción administrativa se ejecuta sin sesión. | `app/controllers/AdminController.php` |
| Carga de archivos maliciosos | Validación de error de subida, peso (3 MB), extensión, **tipo MIME real con `finfo`** y coherencia entre extensión y contenido. Nombre aleatorio; el nombre original nunca llega al disco. | `app/core/Archivo.php` |
| Acceso directo a comprobantes | La carpeta `public/uploads` está bloqueada por `.htaccess`; los archivos se entregan mediante un controlador que exige sesión. | `AdminController::comprobante()` |
| Exposición del código fuente | `.htaccess` con `Require all denied` en `app/`, `config/`, `routes/` y `database/`. Solo `public/` es accesible. | Archivos `.htaccess` |
| Fuerza bruta en el login | Límite de 5 intentos por sesión. | `app/controllers/AuthController.php` |
| Suplantación de matrícula ajena | El registro de pago exige que el código coincida con el de la sesión (`hash_equals`); el reenvío tras una observación exige además el DNI. | `MatriculaController` |
| Cabeceras | `X-Content-Type-Options`, `X-Frame-Options` y `Referrer-Policy` en cada respuesta. | `public/index.php` |

### Observaciones de seguridad pendientes

1. **`public/instalar.php` debe eliminarse** después de la instalación. Solo se ejecuta
   desde `localhost`, pero no debe viajar a un servidor público.
2. En producción, cambiar `APP_ENTORNO` a `produccion` en `config/config.php` para no
   mostrar mensajes de error detallados.
3. En producción, usar un usuario de MySQL con permisos limitados, no `root` sin contraseña.
4. Antes de operar con estudiantes reales: política de retención de comprobantes y copias
   de seguridad, conforme a la Ley N.° 29733.

---

## 3. Revisión de navegación

Todas las rutas se generan con el ayudante `url()`, que calcula la URL base en tiempo de
ejecución: el proyecto funciona con cualquier nombre de carpeta dentro de `htdocs`.

| Ruta | Método | Destino | Protegida |
|---|---|---|---|
| `?r=home` | GET | Página principal | No |
| `?r=cursos` | GET | Catálogo con búsqueda y filtro | No |
| `?r=cursos.detalle&id=` | GET | Ficha del programa | No |
| `?r=matricula&curso=` | GET | Paso 1: datos del participante | No |
| `?r=matricula.guardar` | POST | Crea estudiante y matrícula; genera el código | CSRF |
| `?r=matricula.pago&codigo=` | GET | Paso 2: registro del pago | Código en sesión |
| `?r=matricula.pago.guardar` | POST | Guarda pago y comprobante | CSRF + sesión |
| `?r=matricula.confirmacion&codigo=` | GET | Paso 3: confirmación | Código en sesión |
| `?r=matricula.reintentar` | POST | Reenvío tras pago observado | CSRF + DNI |
| `?r=seguimiento` | GET/POST | Consulta por código | CSRF en POST |
| `?r=constancia&codigo=` | GET | Constancia imprimible | Solo si está confirmada |
| `?r=login` | GET/POST | Acceso administrativo | CSRF |
| `?r=logout` | GET | Cierre de sesión | — |
| `?r=admin` | GET | Dashboard | Sesión |
| `?r=admin.matriculas` | GET | Listado con búsqueda y filtros | Sesión |
| `?r=admin.matricula&id=` | GET | Detalle de la matrícula | Sesión |
| `?r=admin.matricula.estado` | POST | Cambio de estado con observación | Sesión + CSRF |
| `?r=admin.comprobante&id=` | GET | Entrega del comprobante | Sesión |
| `?r=admin.historial` | GET | Historial general | Sesión |
| `?r=admin.cursos` | GET | Gestión de cursos | Sesión |
| `?r=admin.curso&id=` | GET | Alta o edición de curso | Sesión |
| `?r=admin.curso.guardar` | POST | Guarda el curso | Sesión + CSRF |

- Toda ruta desconocida entrega una página 404 con enlaces de retorno.
- No existen enlaces internos rotos: cada `url()` del proyecto apunta a una ruta registrada
  en `routes/web.php`.
- `index.php` de la raíz redirige a `public/index.php`, de modo que
  `http://localhost/matricula-ej-asistida/` funciona directamente.

---

## 4. Revisión de la conexión con MySQL

- **Conexión única** mediante PDO con DSN `mysql:host=127.0.0.1;port=3306;dbname=matricula_ej;charset=utf8mb4`.
  Se usa `127.0.0.1` en lugar de `localhost` para evitar la resolución por socket en Windows.
- **Modo de errores**: `ERRMODE_EXCEPTION`. Si MySQL no responde, el sistema muestra un
  mensaje que indica iniciar MySQL en XAMPP e importar la base de datos, en lugar de una
  pantalla en blanco.
- **Transacciones** en las dos operaciones críticas: creación de la matrícula con su código
  y cambio de estado con su registro en el historial. Si algo falla, se revierte completo.
- **Integridad referencial**: 6 claves foráneas, con `CASCADE` en pagos e historial y
  `RESTRICT` en matrículas para impedir borrar un curso con inscritos.
- **Índices** sobre las columnas de búsqueda del panel: código, DNI, estado, curso y fecha.
- **Codificación** `utf8mb4_unicode_ci` en base, tablas y conexión: las tildes y la ñ se
  guardan y se muestran correctamente.
- **Verificación asistida**: `public/instalar.php` comprueba la conexión, la existencia de
  las 7 tablas, los permisos de la carpeta de comprobantes y las extensiones `pdo_mysql`
  y `fileinfo`, y reporta cada punto como OK o ERROR.

---

## 5. Qué falta verificar en ejecución

Estas comprobaciones requieren XAMPP y están descritas paso a paso en el README (pruebas
P1 a P10) y en el Anexo 28 del documento:

1. Ejecutar `public/instalar.php` y confirmar que los cinco puntos quedan en OK.
2. Registrar una matrícula completa y comprobar las filas creadas en phpMyAdmin.
3. Subir un comprobante válido y dos inválidos (un `.txt` y uno mayor de 3 MB).
4. Cambiar el estado desde el panel y verificar el historial.
5. Abrir la constancia de una matrícula confirmada.
6. Revisar el sistema a 390 píxeles de ancho.

Si alguna prueba falla, el mensaje de error de PHP indicará el archivo y la línea: el
entorno viene configurado en modo desarrollo precisamente para eso.
