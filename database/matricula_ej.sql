-- =============================================================================
--  MATRICULA EJ ASISTIDA
--  Escuela de Especializacion Juridica y Comunicacion Estrategica
--  Base de datos MySQL 8 - Script completo de creacion y datos de prueba
--
--  Importacion desde phpMyAdmin:
--    1. Abrir http://localhost/phpmyadmin
--    2. Pestana "Importar" -> seleccionar este archivo -> Continuar
--    3. Ejecutar luego http://localhost/matricula-ej-asistida/public/instalar.php
--       para generar la contrasena del administrador con password_hash().
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS `matricula_ej`;
CREATE DATABASE `matricula_ej`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `matricula_ej`;

-- -----------------------------------------------------------------------------
-- 1. USUARIOS (personal administrativo que accede al panel)
-- -----------------------------------------------------------------------------
CREATE TABLE `usuarios` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario`       VARCHAR(40)  NOT NULL,
    `nombres`       VARCHAR(80)  NOT NULL,
    `apellidos`     VARCHAR(80)  NOT NULL,
    `email`         VARCHAR(120) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `rol`           ENUM('admin','operador') NOT NULL DEFAULT 'operador',
    `activo`        TINYINT(1)   NOT NULL DEFAULT 1,
    `ultimo_acceso` DATETIME     NULL DEFAULT NULL,
    `creado_en`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_usuarios_usuario` (`usuario`),
    UNIQUE KEY `uk_usuarios_email`   (`email`),
    KEY `idx_usuarios_rol` (`rol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. CURSOS
-- -----------------------------------------------------------------------------
CREATE TABLE `cursos` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `codigo`         VARCHAR(20)  NOT NULL,
    `nombre`         VARCHAR(150) NOT NULL,
    `descripcion`    TEXT         NOT NULL,
    `docente`        VARCHAR(120) NOT NULL,
    `modalidad`      VARCHAR(40)  NOT NULL,
    `duracion_horas` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `duracion_texto` VARCHAR(60)  NOT NULL,
    `horario`        VARCHAR(120) NOT NULL,
    `precio`         DECIMAL(10,2) NOT NULL,
    `certificacion`  VARCHAR(150) NOT NULL,
    `destacado`      TINYINT(1)   NOT NULL DEFAULT 0,
    `activo`         TINYINT(1)   NOT NULL DEFAULT 1,
    `creado_en`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_cursos_codigo` (`codigo`),
    KEY `idx_cursos_activo`    (`activo`),
    KEY `idx_cursos_destacado` (`destacado`),
    KEY `idx_cursos_modalidad` (`modalidad`),
    CONSTRAINT `chk_cursos_precio` CHECK (`precio` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. ESTUDIANTES (datos personales normalizados, evita repetir el DNI)
-- -----------------------------------------------------------------------------
CREATE TABLE `estudiantes` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `dni`       CHAR(8)      NOT NULL,
    `nombres`   VARCHAR(80)  NOT NULL,
    `apellidos` VARCHAR(80)  NOT NULL,
    `email`     VARCHAR(120) NOT NULL,
    `celular`   CHAR(9)      NOT NULL,
    `creado_en` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_estudiantes_dni` (`dni`),
    KEY `idx_estudiantes_email`  (`email`),
    KEY `idx_estudiantes_nombre` (`apellidos`, `nombres`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. METODOS DE PAGO configurados por la institucion
-- -----------------------------------------------------------------------------
CREATE TABLE `metodos_pago` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre`        VARCHAR(60)  NOT NULL,
    `tipo`          ENUM('billetera','transferencia','deposito') NOT NULL DEFAULT 'transferencia',
    `titular`       VARCHAR(120) NOT NULL,
    `numero`        VARCHAR(120) NOT NULL,
    `instrucciones` VARCHAR(255) NOT NULL,
    `orden`         TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `activo`        TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `idx_metodos_activo` (`activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. MATRICULAS
-- -----------------------------------------------------------------------------
CREATE TABLE `matriculas` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `codigo`         VARCHAR(20)  NOT NULL,
    `estudiante_id`  INT UNSIGNED NOT NULL,
    `curso_id`       INT UNSIGNED NOT NULL,
    `monto_total`    DECIMAL(10,2) NOT NULL,
    `estado`         ENUM('recibido','en_revision','pago_observado','confirmado','acceso_enviado')
                     NOT NULL DEFAULT 'recibido',
    `observaciones`  VARCHAR(500) NOT NULL DEFAULT '',
    `creado_en`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` DATETIME     NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_matriculas_codigo` (`codigo`),
    UNIQUE KEY `uk_matriculas_estudiante_curso` (`estudiante_id`, `curso_id`),
    KEY `idx_matriculas_estado` (`estado`),
    KEY `idx_matriculas_curso`  (`curso_id`),
    KEY `idx_matriculas_fecha`  (`creado_en`),
    CONSTRAINT `fk_matriculas_estudiante` FOREIGN KEY (`estudiante_id`)
        REFERENCES `estudiantes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_matriculas_curso` FOREIGN KEY (`curso_id`)
        REFERENCES `cursos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. PAGOS (un comprobante por registro, asociado a la matricula)
-- -----------------------------------------------------------------------------
CREATE TABLE `pagos` (
    `id`                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `matricula_id`         INT UNSIGNED NOT NULL,
    `metodo_pago_id`       INT UNSIGNED NULL DEFAULT NULL,
    `monto`                DECIMAL(10,2) NOT NULL,
    `numero_operacion`     VARCHAR(40)  NOT NULL,
    `fecha_pago`           DATE         NOT NULL,
    `comprobante_archivo`  VARCHAR(120) NOT NULL,
    `comprobante_original` VARCHAR(150) NOT NULL DEFAULT '',
    `comprobante_mime`     VARCHAR(60)  NOT NULL DEFAULT '',
    `comprobante_peso`     INT UNSIGNED NOT NULL DEFAULT 0,
    `estado`               ENUM('registrado','validado','observado') NOT NULL DEFAULT 'registrado',
    `creado_en`            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pagos_matricula` (`matricula_id`),
    KEY `idx_pagos_estado`    (`estado`),
    KEY `idx_pagos_operacion` (`numero_operacion`),
    CONSTRAINT `fk_pagos_matricula` FOREIGN KEY (`matricula_id`)
        REFERENCES `matriculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pagos_metodo` FOREIGN KEY (`metodo_pago_id`)
        REFERENCES `metodos_pago` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `chk_pagos_monto` CHECK (`monto` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. HISTORIAL DE ESTADOS (trazabilidad de cada cambio)
-- -----------------------------------------------------------------------------
CREATE TABLE `historial_estados` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `matricula_id`    INT UNSIGNED NOT NULL,
    `estado_anterior` ENUM('recibido','en_revision','pago_observado','confirmado','acceso_enviado') NULL DEFAULT NULL,
    `estado_nuevo`    ENUM('recibido','en_revision','pago_observado','confirmado','acceso_enviado') NOT NULL,
    `observacion`     VARCHAR(500) NOT NULL DEFAULT '',
    `usuario_id`      INT UNSIGNED NULL DEFAULT NULL,
    `creado_en`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_historial_matricula` (`matricula_id`),
    KEY `idx_historial_fecha`     (`creado_en`),
    CONSTRAINT `fk_historial_matricula` FOREIGN KEY (`matricula_id`)
        REFERENCES `matriculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_historial_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================================
--  DATOS INICIALES
-- =============================================================================

-- Cuenta administrativa inicial.
-- IMPORTANTE: el hash definitivo lo genera public/instalar.php con password_hash().
-- Usuario: admin   |   Contrasena: Admin2026$
INSERT INTO `usuarios` (`id`, `usuario`, `nombres`, `apellidos`, `email`, `password_hash`, `rol`, `activo`) VALUES
(1, 'admin', 'Lilia', 'Guerra Macedo', 'admin@escuelajuridica.edu.pe',
 'PENDIENTE-EJECUTAR-public/instalar.php', 'admin', 1),
(2, 'operador', 'Rosa', 'Camacho Linares', 'operaciones@escuelajuridica.edu.pe',
 'PENDIENTE-EJECUTAR-public/instalar.php', 'operador', 1);

-- Medios de pago configurados
INSERT INTO `metodos_pago` (`id`, `nombre`, `tipo`, `titular`, `numero`, `instrucciones`, `orden`, `activo`) VALUES
(1, 'Yape', 'billetera', 'Escuela Juridica EIRL', 'Celular 999 000 777',
 'Yapea el monto exacto y adjunta la constancia de la operacion.', 1, 1),
(2, 'Transferencia BCP', 'transferencia', 'Escuela Juridica EIRL', 'Cta. 191-9876543-0-25 / CCI 002-191-009876543025-10',
 'Transfiere desde tu banca movil y adjunta la constancia en PDF o imagen.', 2, 1),
(3, 'Transferencia BBVA', 'transferencia', 'Escuela Juridica EIRL', 'Cta. 0011-0234-0200123456 / CCI 011-234-000200123456-12',
 'Indica tu nombre completo en el detalle de la operacion.', 3, 1),
(4, 'Deposito en agente Interbank', 'deposito', 'Escuela Juridica EIRL', 'Cta. 200-3001234567',
 'Conserva el voucher del agente y adjunta una foto legible.', 4, 1);

-- Catalogo de cursos
INSERT INTO `cursos`
(`id`, `codigo`, `nombre`, `descripcion`, `docente`, `modalidad`, `duracion_horas`, `duracion_texto`, `horario`, `precio`, `certificacion`, `destacado`, `activo`) VALUES
(1, 'EJ-DRN-01', 'Diplomado en Derecho Registral y Notarial',
 'Programa integral sobre la calificacion registral, principios registrales, tecnica notarial y el tratamiento de los actos inscribibles en SUNARP. Incluye analisis de casos reales de inscripcion, rectificacion y oposicion.',
 'Dr. Jorge Rojas Mendoza', 'Virtual grabado', 102, '3 meses', 'Acceso inmediato las 24 horas', 1200.00,
 'Certificado digital con el respaldo del Colegio de Abogados del Sur', 1, 1),
(2, 'EJ-CIN-02', 'Curso de Contratos Inmobiliarios',
 'Estudio practico de la compraventa, el arrendamiento financiero, la hipoteca y los contratos preparatorios aplicados a operaciones inmobiliarias, con enfasis en la redaccion de clausulas y la prevencion de contingencias.',
 'Mg. Patricia Valdivia Soto', 'Virtual en vivo', 48, '6 semanas', 'Martes y jueves de 19:00 a 21:00', 650.00,
 'Certificado digital de 48 horas academicas', 1, 1),
(3, 'EJ-DAD-03', 'Diplomado en Derecho Administrativo y Procedimiento Sancionador',
 'Analisis del procedimiento administrativo general, la potestad sancionadora del Estado, los recursos impugnatorios y la defensa del administrado ante entidades publicas.',
 'Dr. Miguel Angel Quispe Flores', 'Virtual en vivo', 90, '3 meses', 'Lunes y miercoles de 19:30 a 21:30', 1100.00,
 'Certificado digital y constancia de notas', 1, 1),
(4, 'EJ-URB-04', 'Curso de Derecho Urbanistico y Habilitaciones Urbanas',
 'Marco normativo de las habilitaciones urbanas, licencias de edificacion, independizacion y acumulacion de predios, con revision de expedientes municipales.',
 'Mg. Carla Benites Ramirez', 'Virtual grabado', 36, '5 semanas', 'Acceso inmediato las 24 horas', 520.00,
 'Certificado digital de 36 horas academicas', 0, 1),
(5, 'EJ-SUC-05', 'Taller de Sucesiones y Particion de Bienes',
 'Taller aplicado sobre sucesion intestada y testamentaria, anticipos de legitima, particion convencional y judicial, e inscripcion de la masa hereditaria.',
 'Dra. Elena Zavaleta Prado', 'Semipresencial', 24, '4 semanas', 'Sabados de 9:00 a 13:00', 420.00,
 'Certificado digital de 24 horas academicas', 0, 1),
(6, 'EJ-RED-06', 'Curso de Redaccion Juridica y Comunicacion Estrategica',
 'Herramientas para redactar escritos claros, estructurar argumentos y comunicar estrategicamente ante clientes, entidades publicas y medios.',
 'Lic. Andrea Nunez Ortega', 'Virtual en vivo', 30, '4 semanas', 'Viernes de 18:00 a 21:00', 380.00,
 'Certificado digital de 30 horas academicas', 0, 1),
(7, 'EJ-ARB-07', 'Seminario de Arbitraje en Contrataciones del Estado',
 'Seminario sobre el convenio arbitral, la designacion de arbitros, el desarrollo del proceso y la ejecucion del laudo en contrataciones publicas.',
 'Dr. Jorge Rojas Mendoza', 'Virtual en vivo', 16, '2 semanas', 'Miercoles de 19:00 a 22:00', 290.00,
 'Certificado digital de 16 horas academicas', 0, 0);

-- Estudiantes de prueba
INSERT INTO `estudiantes` (`id`, `dni`, `nombres`, `apellidos`, `email`, `celular`, `creado_en`) VALUES
(1, '71234567', 'Andrea', 'Rojas Caceres',   'andrea.rojas@correo.pe',    '987654321', NOW() - INTERVAL 12 DAY),
(2, '45678912', 'Carlos', 'Mendoza Ticona',  'carlos.mendoza@correo.pe',  '956231478', NOW() - INTERVAL 9 DAY),
(3, '09876543', 'Patricia', 'Valdivia Leon', 'patricia.valdivia@estudio.pe', '998471236', NOW() - INTERVAL 6 DAY),
(4, '70123456', 'Miguel Angel', 'Quispe Huaman', 'ma.quispe@gobierno.pe', '931578246', NOW() - INTERVAL 3 DAY),
(5, '48125796', 'Rosa Elena', 'Camacho Linares', 'rosa.camacho@correo.pe', '945128763', NOW() - INTERVAL 1 DAY);

-- Matriculas de prueba (cubren los cinco estados del proceso)
INSERT INTO `matriculas` (`id`, `codigo`, `estudiante_id`, `curso_id`, `monto_total`, `estado`, `observaciones`, `creado_en`, `actualizado_en`) VALUES
(1, 'EJ-2026-0001', 1, 1, 1200.00, 'acceso_enviado',
 'Credenciales del aula virtual enviadas al correo registrado.', NOW() - INTERVAL 12 DAY, NOW() - INTERVAL 11 DAY),
(2, 'EJ-2026-0002', 2, 2,  650.00, 'confirmado',
 'Pago validado. Matricula confirmada.', NOW() - INTERVAL 9 DAY, NOW() - INTERVAL 8 DAY),
(3, 'EJ-2026-0003', 3, 3, 1100.00, 'pago_observado',
 'El comprobante no muestra el numero de operacion. Vuelve a adjuntarlo con la constancia completa.',
 NOW() - INTERVAL 6 DAY, NOW() - INTERVAL 5 DAY),
(4, 'EJ-2026-0004', 4, 4,  520.00, 'en_revision',
 'Comprobante recibido. Pago en proceso de validacion por el area administrativa.',
 NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 3 DAY),
(5, 'EJ-2026-0005', 5, 2,  650.00, 'recibido',
 '', NOW() - INTERVAL 1 DAY, NULL);

-- Pagos de prueba
-- Nota: los archivos de comprobante son nombres de ejemplo; las matriculas nuevas
-- generan archivos reales dentro de public/uploads/comprobantes.
INSERT INTO `pagos`
(`id`, `matricula_id`, `metodo_pago_id`, `monto`, `numero_operacion`, `fecha_pago`, `comprobante_archivo`, `comprobante_original`, `comprobante_mime`, `comprobante_peso`, `estado`, `creado_en`) VALUES
(1, 1, 1, 1200.00, '00984512', CURDATE() - INTERVAL 12 DAY, 'demo_ej2026_0001.jpg', 'yape-andrea.jpg', 'image/jpeg', 184320, 'validado',  NOW() - INTERVAL 12 DAY),
(2, 2, 2,  650.00, '31567890', CURDATE() - INTERVAL 9 DAY,  'demo_ej2026_0002.pdf', 'constancia-bcp.pdf', 'application/pdf', 96112, 'validado',  NOW() - INTERVAL 9 DAY),
(3, 3, 3, 1100.00, '00011122', CURDATE() - INTERVAL 6 DAY,  'demo_ej2026_0003.jpg', 'transferencia.jpg', 'image/jpeg', 142336, 'observado', NOW() - INTERVAL 6 DAY),
(4, 4, 1,  520.00, '00765431', CURDATE() - INTERVAL 3 DAY,  'demo_ej2026_0004.png', 'yape-miguel.png', 'image/png', 210944, 'registrado', NOW() - INTERVAL 3 DAY);

-- Historial de estados (trazabilidad completa de cada matricula)
INSERT INTO `historial_estados` (`matricula_id`, `estado_anterior`, `estado_nuevo`, `observacion`, `usuario_id`, `creado_en`) VALUES
(1, NULL,          'recibido',       'Solicitud de matricula registrada por el estudiante.', NULL, NOW() - INTERVAL 12 DAY),
(1, 'recibido',    'en_revision',    'Comprobante recibido. Pago en proceso de validacion.', NULL, NOW() - INTERVAL 12 DAY),
(1, 'en_revision', 'confirmado',     'Pago validado por S/ 1200.00. Operacion verificada en el extracto.', 1, NOW() - INTERVAL 11 DAY),
(1, 'confirmado',  'acceso_enviado', 'Credenciales del aula virtual enviadas al correo registrado.', 1, NOW() - INTERVAL 11 DAY),

(2, NULL,          'recibido',       'Solicitud de matricula registrada por el estudiante.', NULL, NOW() - INTERVAL 9 DAY),
(2, 'recibido',    'en_revision',    'Comprobante recibido. Pago en proceso de validacion.', NULL, NOW() - INTERVAL 9 DAY),
(2, 'en_revision', 'confirmado',     'Pago validado. Matricula confirmada.', 1, NOW() - INTERVAL 8 DAY),

(3, NULL,          'recibido',       'Solicitud de matricula registrada por el estudiante.', NULL, NOW() - INTERVAL 6 DAY),
(3, 'recibido',    'en_revision',    'Comprobante recibido. Pago en proceso de validacion.', NULL, NOW() - INTERVAL 6 DAY),
(3, 'en_revision', 'pago_observado', 'El comprobante no muestra el numero de operacion. Vuelve a adjuntarlo.', 2, NOW() - INTERVAL 5 DAY),

(4, NULL,          'recibido',       'Solicitud de matricula registrada por el estudiante.', NULL, NOW() - INTERVAL 3 DAY),
(4, 'recibido',    'en_revision',    'Comprobante recibido. Pago en proceso de validacion.', NULL, NOW() - INTERVAL 3 DAY),

(5, NULL,          'recibido',       'Solicitud de matricula registrada por el estudiante.', NULL, NOW() - INTERVAL 1 DAY);

-- =============================================================================
--  CONSULTAS DE VERIFICACION RAPIDA (opcionales)
-- =============================================================================
-- SELECT m.codigo, CONCAT(e.nombres,' ',e.apellidos) AS estudiante, c.nombre AS curso, m.estado
--   FROM matriculas m
--   JOIN estudiantes e ON e.id = m.estudiante_id
--   JOIN cursos c      ON c.id = m.curso_id
--  ORDER BY m.creado_en DESC;
