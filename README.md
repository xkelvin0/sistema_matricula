# Matrícula EJ Asistida

Sistema web de matrícula, registro de pagos y seguimiento para la **Escuela de Especialización
Jurídica y Comunicación Estratégica (Escuela Jurídica)**.

Es la implementación funcional del MVP descrito en el Avance de Proyecto Final 3: reúne en un solo
recorrido la ficha del programa, la matrícula guiada, el registro del comprobante, el seguimiento
con código y la confirmación con constancia imprimible, además de un panel administrativo para
validar pagos y actualizar estados.

---

## 1. Tecnologías utilizadas

| Capa | Tecnología |
|---|---|
| Lenguaje de servidor | PHP 8.0 o superior (probado con PHP 8.2) |
| Base de datos | MySQL 8 (InnoDB, utf8mb4) |
| Acceso a datos | PDO con sentencias preparadas |
| Frontend | HTML5, CSS3 (sin frameworks) y JavaScript puro (ES5/ES6, sin librerías) |
| Servidor local | XAMPP (Apache + MySQL + phpMyAdmin) |
| Editor usado | Visual Studio Code |
| Arquitectura | MVC propio: modelos, vistas, controladores, enrutador y núcleo de utilidades |

No se usan React, Angular, Vue, Node.js, Laravel ni ningún framework o dependencia externa.
**No se requiere Composer**: el proyecto funciona copiándolo dentro de `htdocs`.

---

## 2. Requisitos

- XAMPP con **PHP 8.0 o superior** y **MySQL 8** (o MariaDB 10.4+).
- Extensiones de PHP activas: `pdo_mysql` y `fileinfo` (vienen activas por defecto en XAMPP).
- Un navegador actualizado (Chrome, Edge o Firefox).

---

## 3. Instalación paso a paso en XAMPP

1. **Copiar el proyecto**
   Copia la carpeta `matricula-ej-asistida` dentro de `C:\xampp\htdocs\`.
   La ruta final debe ser: `C:\xampp\htdocs\matricula-ej-asistida`.

2. **Iniciar los servicios**
   Abre el *XAMPP Control Panel* y presiona **Start** en **Apache** y en **MySQL**.

3. **Importar la base de datos**
   - Entra a <http://localhost/phpmyadmin>.
   - Pestaña **Importar** → **Seleccionar archivo** → elige
     `matricula-ej-asistida/database/matricula_ej.sql` → **Continuar**.
   - El script crea la base `matricula_ej`, sus 7 tablas y los datos de prueba.
     (Si la base ya existía, el script la elimina y la vuelve a crear.)

4. **Generar la contraseña del administrador** *(paso obligatorio, una sola vez)*
   Abre <http://localhost/matricula-ej-asistida/public/instalar.php>.
   Esta página verifica la conexión, las tablas, la carpeta de comprobantes y
   **genera los hashes de las cuentas con `password_hash()`**.
   Debes ver todos los puntos en **OK**.

5. **Entrar al sistema**
   - Sitio del estudiante: <http://localhost/matricula-ej-asistida/>
   - Panel administrativo: <http://localhost/matricula-ej-asistida/public/index.php?r=login>

6. **Recomendado antes de entregar**: elimina el archivo `public/instalar.php`.

> Si copias el proyecto con otro nombre de carpeta, el sistema sigue funcionando:
> todas las rutas se calculan en tiempo de ejecución.

---

## 4. Credenciales iniciales

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `Admin2026$` |
| Operador | `operador` | `Operador2026$` |

Las contraseñas se guardan cifradas con `password_hash()` (bcrypt) y se verifican con
`password_verify()`. Puedes cambiarlas en `config/config.php` y volver a ejecutar `instalar.php`.

Los **estudiantes no necesitan cuenta**: se matriculan y consultan su estado con el código de
matrícula (por ejemplo, `EJ-2026-0001`).

---

## 5. Estructura del proyecto

```
matricula-ej-asistida/
├── app/
│   ├── controllers/            Controladores (uno por módulo)
│   │   ├── HomeController.php
│   │   ├── CursoController.php
│   │   ├── MatriculaController.php   (flujo completo del estudiante)
│   │   ├── SeguimientoController.php
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   └── ErrorController.php
│   ├── core/                   Núcleo del framework propio
│   │   ├── Database.php        Conexión PDO única + helpers de consulta
│   │   ├── Controller.php      Renderizado de vistas y layouts
│   │   ├── Router.php          Enrutador por ?r=
│   │   ├── Auth.php            Sesiones y protección de rutas
│   │   ├── Validador.php       Validaciones de servidor
│   │   ├── Archivo.php         Subida segura de comprobantes
│   │   └── helpers.php         Escape XSS, CSRF, flashes, formatos
│   ├── models/                 Curso, Estudiante, Matricula, Pago, MetodoPago, Historial
│   └── views/                  Vistas separadas por módulo + layouts
├── config/
│   └── config.php              Conexión, rutas de subida, estados y credenciales iniciales
├── database/
│   └── matricula_ej.sql        Script completo: estructura + datos de prueba
├── public/                     Única carpeta expuesta al navegador
│   ├── index.php               Front controller
│   ├── instalar.php            Verificador de instalación (eliminar al terminar)
│   ├── css/estilos.css
│   ├── js/app.js
│   ├── img/
│   └── uploads/comprobantes/   Comprobantes subidos (protegida con .htaccess)
├── routes/
│   └── web.php                 Tabla de rutas
├── index.php                   Redirección a /public
└── README.md
```

---

## 6. Modelo de datos

Siete tablas relacionadas, normalizadas, con claves primarias, foráneas e índices:

| Tabla | Contenido | Relaciones |
|---|---|---|
| `usuarios` | Personal administrativo (admin / operador) | 1:N con `historial_estados` |
| `cursos` | Catálogo académico y comercial | 1:N con `matriculas` |
| `estudiantes` | Datos personales (DNI único) | 1:N con `matriculas` |
| `metodos_pago` | Medios de pago configurados | 1:N con `pagos` |
| `matriculas` | Solicitud, código único y estado | N:1 estudiante y curso |
| `pagos` | Monto, operación y comprobante | N:1 con `matriculas` |
| `historial_estados` | Trazabilidad de cada cambio de estado | N:1 con `matriculas` y `usuarios` |

Restricciones destacadas:

- `matriculas.codigo` es **único** (formato `EJ-AAAA-0000`, generado automáticamente).
- `UNIQUE(estudiante_id, curso_id)` en `matriculas`: evita solicitudes duplicadas del mismo
  estudiante para el mismo curso.
- `estudiantes.dni` es único: un alumno recurrente reutiliza su registro.
- `CHECK` sobre `pagos.monto > 0` y `cursos.precio >= 0`.
- Claves foráneas con `ON DELETE CASCADE` (pagos e historial) y `RESTRICT` (matrículas).

---

## 7. Flujo del estudiante (el recorrido completo)

1. **Inicio** → cursos destacados y acceso directo a matrícula o seguimiento.
2. **Catálogo** → búsqueda por texto y filtro por modalidad; cada tarjeta muestra nombre,
   descripción, docente, modalidad, duración, precio y certificación.
3. **Ficha del curso** → información completa en una sola vista y botón *Matricularme*.
4. **Paso 1 – Registro** → nombres, apellidos, DNI, correo (con confirmación), celular y curso.
   Al enviarlo se genera el **código único de matrícula** y el estado pasa a *Recibido*.
5. **Paso 2 – Pago** → medios de pago configurados, monto, fecha, número de operación y
   carga del comprobante. El estado pasa a *En revisión*.
6. **Paso 3 – Confirmación** → resumen, código destacado, línea de estados y próximo paso.
7. **Seguimiento** → con el código se consulta estado, observaciones, pagos e historial.
   Si el pago fue observado, el estudiante puede volver a cargar su comprobante
   (verificando su DNI).
8. **Constancia** → cuando el administrador confirma, aparece la constancia imprimible
   (botón *Imprimir o guardar en PDF*).

### Estados del proceso

`Recibido` → `En revisión` → `Pago observado` (si corresponde) → `Confirmado` → `Acceso enviado`

Cada cambio queda registrado en `historial_estados` con fecha, observación y responsable.

---

## 8. Funcionalidades implementadas

**Módulo público**
- [x] Página principal con presentación institucional y cursos destacados.
- [x] Catálogo de cursos leído desde MySQL, con búsqueda y filtro por modalidad.
- [x] Ficha de detalle con todos los datos del programa.
- [x] Formulario de matrícula con validación en cliente y servidor.
- [x] Generación automática del código único de matrícula.
- [x] Registro de pagos con medios configurables y carga de comprobante.
- [x] Almacenamiento del comprobante en el servidor y asociación a la matrícula.
- [x] Confirmación de recepción con resumen del pago.
- [x] Seguimiento por código: estado, observaciones, próximo paso, pagos e historial.
- [x] Reenvío de comprobante cuando el pago fue observado.
- [x] Constancia de matrícula imprimible (disponible al confirmar).

**Panel administrativo**
- [x] Login protegido con usuario y contraseña cifrada.
- [x] Dashboard con indicadores, matrículas por estado y por curso.
- [x] Listado de matrículas con búsqueda por código, DNI, nombre o correo.
- [x] Filtro por estado.
- [x] Detalle completo del estudiante, del curso y del pago.
- [x] Visualización del comprobante (servido por PHP, no por URL pública).
- [x] Alerta automática cuando el monto declarado es menor al precio del curso.
- [x] Actualización de estados con observación obligatoria al observar un pago.
- [x] Historial de cambios por matrícula y general.
- [x] Gestión de cursos: alta, edición, activación y destacado.
- [x] Detección de otras matrículas del mismo DNI (alumno recurrente).

---

## 9. Seguridad implementada

| Medida | Dónde |
|---|---|
| Consultas preparadas con PDO (anti SQL Injection) | `app/core/Database.php` y todos los modelos |
| Escape de salida con `htmlspecialchars` (anti XSS) | función `e()` usada en todas las vistas |
| Contraseñas con `password_hash()` / `password_verify()` + rehash | `app/core/Auth.php` |
| Token CSRF en todos los formularios POST | `csrf_campo()` / `csrf_verificar()` |
| Control de sesión y `session_regenerate_id()` al iniciar sesión | `app/core/Auth.php` |
| Protección de rutas administrativas | `Auth::requerir()` en el constructor de `AdminController` |
| Validación de formato, tamaño y **tipo MIME real** de los adjuntos | `app/core/Archivo.php` |
| Límite de 3 MB y extensiones permitidas (JPG, PNG, PDF) | `config/config.php` |
| Nombre aleatorio del archivo guardado (el original nunca llega al disco) | `app/core/Archivo.php` |
| Comprobantes servidos solo al administrador autenticado | `AdminController::comprobante()` |
| Carpetas `app/`, `config/`, `routes/`, `database/` y `uploads/` bloqueadas | archivos `.htaccess` |
| Cabeceras `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` | `public/index.php` |
| Límite de intentos de inicio de sesión por sesión | `AuthController` |

La validación de JavaScript es solo una ayuda visual: **toda entrada se vuelve a validar en PHP**.

---

## 10. Datos de prueba incluidos

- **7 cursos** (6 activos y 1 inactivo, para probar el filtro del catálogo).
- **4 medios de pago** configurados (Yape, BCP, BBVA, agente Interbank).
- **5 estudiantes** y **5 matrículas**, una por cada estado del proceso:

| Código | Estudiante | Curso | Estado |
|---|---|---|---|
| `EJ-2026-0001` | Andrea Rojas Cáceres | Diplomado en Derecho Registral y Notarial | Acceso enviado |
| `EJ-2026-0002` | Carlos Mendoza Ticona | Curso de Contratos Inmobiliarios | Confirmado |
| `EJ-2026-0003` | Patricia Valdivia León | Diplomado en Derecho Administrativo | Pago observado |
| `EJ-2026-0004` | Miguel Ángel Quispe Huamán | Derecho Urbanístico | En revisión |
| `EJ-2026-0005` | Rosa Elena Camacho Linares | Contratos Inmobiliarios | Recibido |

> Los comprobantes de estas matrículas de ejemplo son registros de datos: el archivo físico no
> está incluido, por lo que el panel muestra un aviso en lugar de la imagen. Los comprobantes
> que cargues durante las pruebas sí se guardan y se visualizan normalmente.

---

## 11. Pruebas básicas de funcionamiento

Realiza estas pruebas después de instalar. Son las mismas del plan de pruebas del Avance 3.

**P1. Catálogo desde la base de datos**
1. Abre <http://localhost/matricula-ej-asistida/>, pulsa *Consultar cursos*.
2. Escribe "registral" en el buscador → debe quedar solo el diplomado correspondiente.
   *Resultado esperado:* los cursos provienen de MySQL, no de HTML fijo.

**P2. Validación del formulario (frontend y backend)**
1. Entra a *Matricularme* y pulsa *Continuar al pago* con los campos vacíos.
   *Esperado:* mensajes de error bajo cada campo.
2. Escribe un DNI de 5 dígitos y dos correos distintos.
   *Esperado:* "El DNI debe tener 8 dígitos" y "Los correos no coinciden".
3. Para comprobar el backend, desactiva JavaScript y repite: los mensajes siguen apareciendo
   (esta vez generados por PHP).

**P3. Registro de matrícula y código único**
1. Completa el formulario con datos válidos (por ejemplo, DNI `12345678`).
   *Esperado:* se genera un código `EJ-2026-00XX` y el estado inicial es *Recibido*.
2. Verifica en phpMyAdmin: hay una fila nueva en `estudiantes`, en `matriculas`
   y en `historial_estados`.

**P4. Registro de pago y comprobante**
1. En el paso 2 elige Yape, deja el monto sugerido, escribe una operación y adjunta una imagen.
   *Esperado:* confirmación en pantalla y estado *En revisión*.
2. Revisa la carpeta `public/uploads/comprobantes`: aparece un archivo con nombre aleatorio.
3. Intenta subir un archivo `.txt` o uno mayor a 3 MB.
   *Esperado:* el sistema lo rechaza con un mensaje claro.

**P5. Seguimiento**
1. Entra a *Seguimiento* y consulta el código generado.
   *Esperado:* línea de 5 estados, próximo paso e historial.
2. Consulta un código inexistente (`EJ-2026-9999`).
   *Esperado:* mensaje de "no encontramos ninguna matrícula".

**P6. Panel administrativo y cambio de estado**
1. Inicia sesión con `admin` / `Admin2026$`.
2. Busca tu matrícula por DNI, ábrela y cambia el estado a *Confirmado* con una observación.
   *Esperado:* el cambio se guarda, aparece en el historial y el pago pasa a *validado*.
3. Vuelve al seguimiento del estudiante: el estado y la observación se actualizaron.

**P7. Constancia**
1. Con la matrícula ya confirmada, pulsa *Ver constancia de matrícula*.
   *Esperado:* documento imprimible con los datos del estudiante, del curso y el código.

**P8. Protección de rutas**
1. Cierra sesión y entra directamente a
   `http://localhost/matricula-ej-asistida/public/index.php?r=admin`.
   *Esperado:* redirección al login con el aviso "Debes iniciar sesión".

**P9. Duplicados**
1. Intenta matricularte otra vez con el mismo DNI en el mismo curso.
   *Esperado:* aviso con el código ya existente y redirección al seguimiento.

**P10. Diseño adaptable**
1. Reduce el navegador a 390 px de ancho (o usa el modo dispositivo).
   *Esperado:* menú colapsado, formularios en una columna y tablas convertidas en tarjetas.

---

## 12. Solución de problemas

| Problema | Causa probable | Solución |
|---|---|---|
| "No se pudo conectar con MySQL" | MySQL apagado o base no importada | Inicia MySQL en XAMPP e importa `database/matricula_ej.sql` |
| El login dice "usuario o contraseña incorrectos" | No se ejecutó `instalar.php` | Abre `public/instalar.php` y vuelve a intentar |
| "No se pudo guardar el comprobante" | Permisos de la carpeta | Verifica que exista `public/uploads/comprobantes` y tenga escritura |
| Error 403 al abrir una carpeta | Comportamiento esperado | `app/`, `config/`, `routes/`, `database/` y `uploads/` están bloqueadas por seguridad |
| Página en blanco | PHP 7 en XAMPP | El proyecto requiere PHP 8 o superior |
| Los acentos se ven mal | Cotejamiento de la base | Reimporta el SQL: usa `utf8mb4_unicode_ci` |

---

## 13. Alcance y límites

- El sistema **no procesa pagos bancarios reales** ni almacena datos de tarjetas: el estudiante
  registra su operación y adjunta el comprobante, y el personal valida manualmente.
- La entrega de credenciales del aula virtual es manual y se representa con el estado
  *Acceso enviado*.
- El envío automático de correos y de WhatsApp no está implementado: la confirmación se entrega
  en pantalla y mediante la constancia imprimible.
- Es un proyecto académico pensado para ejecutarse localmente con XAMPP.

---

## 14. Entrega del producto

El producto se entrega como **archivo ZIP** (`matricula-ej-asistida.zip`), que contiene todo el
código fuente, el script SQL y este README.

Para entregarlo por enlace (Google Drive, OneDrive u otro), verifica que **no quede privado**:

- **Google Drive:** clic derecho sobre el archivo → *Compartir* → en *Acceso general* cambia
  "Restringido" por **"Cualquier usuario con el enlace"** → rol *Lector* → *Copiar vínculo*.
- **OneDrive:** clic derecho → *Compartir* → *Cualquier usuario con el vínculo* → *Copiar vínculo*.
- **Comprobación obligatoria:** abre el enlace en una ventana de incógnito y sin iniciar sesión.
  Si pide permiso o inicio de sesión, el enlace sigue siendo privado.

Software usado para desarrollar y ejecutar el sistema: **Visual Studio Code** (edición del código),
**XAMPP** con **Apache**, **PHP 8** y **MySQL 8** (ejecución), y **phpMyAdmin** (importación de la
base de datos).
