-- ============================================================
-- SENA - SISTEMA DE PROGRAMACIÓN DE INSTRUCTORES
-- Generado desde BACKUP_V800.json
-- ============================================================

-- Usar UTF-8 para acentos
SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- TABLA: dias_semana
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS dias_semana (
    id         TINYINT     PRIMARY KEY,
    nombre     VARCHAR(20) NOT NULL
);

INSERT INTO dias_semana (id, nombre) VALUES
    (1, 'Lunes'),
    (2, 'Martes'),
    (3, 'Miércoles'),
    (4, 'Jueves'),
    (5, 'Viernes');

-- ------------------------------------------------------------
-- TABLA: bloques_horario
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS bloques_horario (
    id         TINYINT     PRIMARY KEY AUTO_INCREMENT,
    nombre     VARCHAR(20) NOT NULL UNIQUE
);

INSERT INTO bloques_horario (nombre) VALUES
    ('MAÑANA'),
    ('TARDE');

-- ------------------------------------------------------------
-- TABLA: trimestres
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS trimestres (
    id         TINYINT     PRIMARY KEY,
    descripcion VARCHAR(50)
);

INSERT INTO trimestres (id, descripcion) VALUES
    ('1', 'Trimestre 1');

-- ------------------------------------------------------------
-- TABLA: instructores
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS instructores (
    id         INT          PRIMARY KEY AUTO_INCREMENT,
    nombre     VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO instructores (nombre) VALUES
    ('ACOSTA REYES AFRANIO'),
    ('ALVAREZ MARTINEZ IDELMA ESTHER'),
    ('AMAYA PERALTA EDILFRETH'),
    ('BAUTE DANGON JAIME JOSE'),
    ('BELEÑO PIÑERES MARTIN'),
    ('BENJUMEA CORDOBA ALEXANDER'),
    ('CASTILLO SARAVIA SORANIS ARLETT'),
    ('CASTRILLÓN SALAZAR JUAN ESTEBAN'),
    ('CORREA PARRA PABLO EMILIO'),
    ('CRUZ GONZALEZ DIANA MARCELA'),
    ('CRUZ GONZALEZ DIANA ZULEYI'),
    ('DAZA GUERRERO JULY'),
    ('DAZA PEREZ GILMER HERNANY'),
    ('DUARTE MARIA EUGENIA'),
    ('ESCALANTE DURAN MARIA FERNANDA'),
    ('ESCOBAR GOMEZ INDIRA JULISA'),
    ('FUENTES VEGA JOHNNY LUIS'),
    ('GAMEZ ROCA MARIA MONICA'),
    ('GARAVIT JAIRITH'),
    ('GARCIA MANDON ALFREDO'),
    ('GUETE GARCIA EDGAR DE JESUS'),
    ('HENAO CASTELLANOS CESAR LIBARDO'),
    ('HERNANDEZ MELISSA'),
    ('JIMENEZ TURIZO ENEIR BENITO'),
    ('LONDOÑO JEFFREY'),
    ('MARTINEZ MARTINEZ LUZ ESTELA'),
    ('MEJIA HAROLD'),
    ('MENDIVIL GAMERO MARTIN EMILIO'),
    ('MERCADO TRESPALACIOS MALORY'),
    ('MOLINA CAMACHO ELKIN EUGENIO'),
    ('MOLINA EDUARDO'),
    ('MONTESINO HOYOS JOSE DAVID'),
    ('MORALES NIEVES FERNANDO JAVIER'),
    ('MOREW DEL PRADO IRLETH KARIM'),
    ('MORILLO MARTELO ADRIAN FABIAN'),
    ('MOVILLA ANDRADE JESÚS DAVID'),
    ('NUÑEZ JAIME'),
    ('OSMAN DAYANA'),
    ('OSORIO CASTRO MILDRETH'),
    ('OSORIO CUELLAR JUAN CARLOS'),
    ('OSPINA PONTON IZAMAR'),
    ('OSPINO CORDOBA CARLOS AUGUSTO'),
    ('OSPINO EUSKADIS'),
    ('PERALES JAIRO ALFONSO'),
    ('PERALES MOLINA MARCO ANTONIO'),
    ('POLO PADILLA CARLOS JULIO'),
    ('PUMAREJO DEYSMAN'),
    ('QUINTERO MARCELA'),
    ('QUINTERO SALCEDO JOHN RICARDO'),
    ('RAMIREZ GUZMAN CARLOS ARTURO');

INSERT INTO instructores (nombre) VALUES
    ('RIAÑO MEDINA MARIA INES'),
    ('RINCONES PEREZ ALEX JESUS'),
    ('RIVERO ELKIN'),
    ('SANTO OLIVERIO'),
    ('TELLEZ SUAREZ IRAIDE'),
    ('TOBON ABELLO ALEXANDER HERNANDO'),
    ('TOFIÑO RIVERA RODRIGO'),
    ('TOUS VITOLA EDWIN ALFREDO'),
    ('USTARIZ ESILDE'),
    ('VASQUEZ MARTHA'),
    ('VERA VELASQUEZ ALEXANDER'),
    ('VILLEGAS MONSALVO ELENA ROSA'),
    ('VILLERO SÁNCHEZ ALFE JOSÉ LUIS'),
    ('VILORIA ALVIZ ROBERT EUSTORGIO');

-- ------------------------------------------------------------
-- TABLA: ambientes
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ambientes (
    id         INT          PRIMARY KEY AUTO_INCREMENT,
    nombre     VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO ambientes (nombre) VALUES
    ('ACUICOLA 2'),
    ('CBC ADSO 1'),
    ('CBC COORDINACIÓN'),
    ('CBC-BIODIVERSIDAD/AGROBIOTECNOLOGIA'),
    ('CHIMICHAGUA'),
    ('CHIRIGUANA'),
    ('CODAZZI'),
    ('CONTAINER'),
    ('EL COPEY'),
    ('ESPMENORES 1'),
    ('ESPMENORES 2'),
    ('ESPMENORES 3'),
    ('GANADERIA 1'),
    ('GANADERIA 2'),
    ('GANADERIA 3'),
    ('INPEC'),
    ('LLERAZCA'),
    ('MICROBIOLOGIA'),
    ('NO APLICA'),
    ('NO DEFINIDO'),
    ('PUEBLO BELLO'),
    ('RAMALITO'),
    ('SAN DIEGO'),
    ('UPARSISTEM  - J10'),
    ('UPARSISTEM  -15'),
    ('UPARSISTEM - J12'),
    ('UPARSISTEM - J16'),
    ('UPARSISTEM - J17'),
    ('UPARSISTEM - J4'),
    ('UPARSISTEM - J7'),
    ('UPARSISTEM - J8'),
    ('UPARSISTEM H1'),
    ('UPARSISTEM H3'),
    ('UPARSISTEM J08'),
    ('UPARSISTEM J1'),
    ('UPARSISTEM J11'),
    ('UPARSISTEM J13'),
    ('UPARSISTEM J14'),
    ('UPARSISTEM J18'),
    ('UPARSISTEM J3'),
    ('UPARSISTEM J4'),
    ('UPARSISTEM J6'),
    ('UPARSISTEM J7'),
    ('UPARSISTEM J9');

-- ------------------------------------------------------------
-- TABLA: fichas
-- Nota: codigo_sena puede tener duplicados cuando el mismo código
--       fue asignado a programas distintos en la fuente original.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS fichas (
    id           INT          PRIMARY KEY AUTO_INCREMENT,
    codigo_sena  VARCHAR(20)  NULL,
    nombre       VARCHAR(200) NOT NULL,
    es_especial  TINYINT(1)   NOT NULL DEFAULT 0,  -- 1 = SENNOVA, PERMISO, etc.
    INDEX idx_codigo (codigo_sena)
);

INSERT INTO fichas (id, codigo_sena, nombre, es_especial) VALUES
    (1, '3387713', 'GESTIÓN DE RECURSOS NATURALES', 0),
    (2, '3387729', 'PROCESAMIENTO DE ALIMENTOS', 0),
    (3, '3316660', 'COCINA', 0),
    (4, '3063101', 'GESTION DE RECURSOS NATURALES', 0),
    (5, NULL, 'PERMISO SINDICAL', 1),
    (6, '3391267', 'TECNICO PROMOTORIA EN MANEJO AMBIENTAL - CODAZZI', 0),
    (7, '3258893', 'TECNICO PROMOTORIA EN MANEJO AMBIENTAL - EL PASO', 0),
    (8, '3360384', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (9, NULL, 'ADSO', 1),
    (10, NULL, 'SENNOVA', 1),
    (11, '3402590', 'SUPERVISIÓN DE ACTIVIDADES DEL SERVICIO DE ASEO', 0),
    (12, '3316623', 'GESTIÓN DE RECURSOS NATURALES', 0),
    (13, '3235044', 'GESTION DE LA PRODUCCION AGRICOLA', 0),
    (14, '3402590', 'SUPERVISION EN SISTEMAS DE AGUA Y SANEAMIENTO', 0),
    (15, '3402590', 'SUPERVISION EN SISTEMAS DE AGUA Y SANEAMIENTO', 0),
    (16, '2977893', 'GESTION EFICIENTE DE LA ENERGIA', 0),
    (17, '3335749', 'GESTION EFICIENTE DE LA ENERGIA', 0),
    (18, '3114549', 'COORDINACION EN SISTEMAS INTEGRADOS DE GESTION', 0),
    (19, NULL, 'SEGUIMIENTO ETAPA PRODUCTIVA', 1),
    (20, '3223894', 'GESTION DE LA PRODUCCION AGRICOLA', 0),
    (21, NULL, 'COMPLEMENTARIO', 1),
    (22, '3387711', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (23, '3115086', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (24, '3235106', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (25, '2999280', 'ANÁLISIS Y DESARROLLO DE SOFTWARE', 0),
    (26, '3317145', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (27, '2999387', 'SUPERVISION DE VENTAS', 0),
    (28, '3317135', 'ASESORIA COMERCIAL', 0),
    (29, '3317092', 'SUPERVISION EN VENTAS', 0),
    (30, '3235165', 'SUPERVISION EN VENTAS', 0),
    (31, '3063985', 'SUPERVISION EN VENTAS', 0),
    (32, '3328456', 'TECNICO PROMOTORIA EN MANEJO AMBIENTAL', 0),
    (33, '3262260', '- PRODUCCIÓN AGROPECUARIA', 0),
    (34, '3267263', 'PRODUCCION AGROPECUARIA - EL COPEY', 0),
    (35, '3242404', '-PRODUCCION AGROPECUARIA', 0),
    (36, '3235204', 'MANTENIMIENTO E INSTALACION DE SISTEMAS SOLARES FOTOVOLTAICOS', 0),
    (37, '3317126', 'MANTENIMIENTO E INSTALACION DE SISTEMAS SOLARES FOTOVOLTAICOS', 0),
    (38, NULL, 'INPEC 3386202 PRODUCCIÓN AGROPECUARIA', 1),
    (39, '3372417', 'PRODUCCIÓN AGROPECUARIA', 0),
    (40, '3308528', 'PRODUCCION AGROPECUARIA', 0),
    (41, '3316740', 'PRODUCCION GANADERA', 0),
    (42, '3316787', 'PRODUCCION AGROPECUARIA', 0),
    (43, '3337904', '- CULTIVO Y COSECHA DE LA PALMA DE ACEITE', 0),
    (44, '3063522', 'PRODUCCION GANADERA', 0),
    (45, '3317104', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (46, '3375828', 'TECNICO PROMOTORIA EN MANEJO AMBIENTAL', 0),
    (47, NULL, 'ADMINISTRATIVO', 1),
    (48, '3320759', 'PRODUCCIÓN AGROPECUARIA', 0),
    (49, '3235023', 'PRODUCCION DE ESPECIES MENORES', 0),
    (50, '3135022', '- PREPARAR ALIMENTOS BALANCEADOS PARA ANIMALES CUMPLIENDO', 0);

INSERT INTO fichas (id, codigo_sena, nombre, es_especial) VALUES
    (51, '3320766', '-PROCESAMIENTO DE FRUTAS Y HORTALIZAS', 0),
    (52, '3235181', 'COORDINACION EN SISTEMAS INTEGRADOS DE GESTION', 0),
    (53, '3064638', 'PRODUCCION DE ESPECIES MENORES', 0),
    (54, '3172692', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (55, '3063959', 'CONTROL DE CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (56, '3316756', 'COORDINACION EN SISTEMAS INTEGRADOS DE GESTION', 0),
    (57, '3308534', '- PRODUCCIÓN AGROPECUARIA', 0),
    (58, '3360373', '-PRODUCCIÓN GANADERA', 0),
    (59, '3235076', 'PRODUCCION GANADERA', 0),
    (60, '3407599', 'GESTION DE LOS DERECHOS DEL CAMPESINO Y ORDENAMIENTO DE LA TERRITORIALIDAD', 0),
    (61, '3316814', 'GESTION DE LA PRODUCCION AGRICOLA', 0),
    (62, '3172679', 'GESTION DE LA PRODUCCION AGRICOLA', 0),
    (63, '2998584', 'GESTION DE LA PRODUCCION AGRICOLA', 0),
    (64, '3063988', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (65, '3376285', '-PRODUCCION DE POLLO DE ENGORDE.', 0),
    (66, '3372293', 'CULTIVO Y COSECHA DE LA PALMA DE ACEITE', 0),
    (67, '3235090', 'PRODUCCION GANADERA', 0),
    (68, '3223895', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (69, '3316035', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (70, '3063129', 'PROCESAMIENTO DE ALIMENTOS', 0),
    (71, '3316753', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (72, NULL, 'TECNICO PRODUCCIÓN ACUICOLA - NUEVO CAMPESENA', 1),
    (73, '3135022', '- ACUICULTURA', 0),
    (74, NULL, 'SEGUIMIENTO PRODUCTIVA', 1),
    (75, '3265532', '- PRODUCCION AGROPECUARIA - BECERRIL 6 HORAS', 0),
    (76, '3312010', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (77, '3379813', 'OPERARIO PROCESOS DE PANADERIA', 0),
    (78, '3235163', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (79, '2877038', '- (VACIO)', 0),
    (80, '3372281', '- PRODUCCION AGROPECUARIA', 0),
    (81, '2998608', 'CONTROL DE LA CALIDAD EN LA INDUSTRIA DE ALIMENTOS', 0),
    (82, '3317154', 'PROMOTORIA EN MANEJO AMBIENTAL - CHIRIGUANA', 0),
    (83, '3337908', 'PRODUCCION AGROPECUARIA EL COPEY', 0),
    (84, '2999358', 'COORDINACION EN SISTEMAS INTEGRADOS DE GESTION', 0),
    (85, '2999359', 'COORDINACION EN SISTEMAS INTEGRADOS DE GESTION', 0),
    (86, '3317145', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (87, '3235153', 'ASISTENCIA ADMINISTRATIVA .', 0),
    (88, '3235151', 'ASISTENCIA ADMINISTRATIVA CHIMICHAGUA', 0),
    (89, '3360384', 'ANALISIS Y DESARROLLO DE SOFTWARE', 0),
    (90, '3317180', 'EJECUCION DE PROGRAMAS DEPORTIVOS. CODAZZI', 0),
    (91, '2999387', 'SUPERVISION DE VENTAS', 0),
    (92, '3235167', 'EJECUCIÓN DE PROGRAMAS DEPORTIVO', 0),
    (93, '3335618', 'SERVICIOS COMERCIALES Y FINANCIEROS', 0),
    (94, '3216435', 'PRODUCCIÓN AGROPECUARIA - PUEBLO BELLO', 0),
    (95, '3386202', 'PRODUCCIÓN AGROPECUARIA - INPEC', 0),
    (96, '3386181', 'PISCICULTURA.', 0),
    (97, '3379813', 'OPERARIO PROCESOS DE PANADERIA', 0),
    (98, '3400299', 'COCINA', 0),
    (99, '3182557', 'COCINA - EL COPEY - CLAUDIA', 0);

-- ------------------------------------------------------------
-- TABLA: asignaciones
-- Tabla principal: qué instructor, en qué ficha, qué día y bloque
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS asignaciones (
    id              INT       PRIMARY KEY AUTO_INCREMENT,
    trimestre_id    TINYINT   NOT NULL,
    instructor_id   INT       NOT NULL,
    ficha_id        INT       NOT NULL,
    dia_id          TINYINT   NOT NULL,
    bloque_id       TINYINT   NOT NULL,
    ambiente_id     INT       NULL,
    horas_sesion    TINYINT   NULL,
    FOREIGN KEY (trimestre_id)  REFERENCES trimestres(id),
    FOREIGN KEY (instructor_id) REFERENCES instructores(id),
    FOREIGN KEY (ficha_id)      REFERENCES fichas(id),
    FOREIGN KEY (dia_id)        REFERENCES dias_semana(id),
    FOREIGN KEY (bloque_id)     REFERENCES bloques_horario(id),
    FOREIGN KEY (ambiente_id)   REFERENCES ambientes(id)
);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 62, 1, 1, 1, NULL, NULL),
    (1, 62, 2, 4, 2, NULL, NULL),
    (1, 62, 3, 5, 1, NULL, NULL),
    (1, 3, 4, 1, 1, NULL, NULL),
    (1, 3, 1, 3, 1, NULL, NULL),
    (1, 3, 5, 5, 1, NULL, NULL),
    (1, 45, 6, 1, 1, NULL, NULL),
    (1, 45, 7, 2, 1, NULL, NULL),
    (1, 45, 8, 4, 1, NULL, NULL),
    (1, 45, 9, 5, 2, NULL, NULL),
    (1, 3, 6, 2, 2, NULL, NULL),
    (1, 40, 10, 3, 1, NULL, NULL),
    (1, 40, 11, 4, 1, NULL, NULL),
    (1, 40, 5, 5, 1, NULL, NULL),
    (1, 24, 12, 1, 1, NULL, NULL),
    (1, 24, 1, 2, 1, NULL, NULL),
    (1, 24, 4, 3, 1, NULL, NULL),
    (1, 24, 13, 4, 1, NULL, NULL),
    (1, 61, 14, 2, 1, NULL, NULL),
    (1, 10, 12, 3, 1, 4, 6),
    (1, 10, 12, 4, 1, 4, 6),
    (1, 10, 1, 5, 1, 3, 6),
    (1, 56, 15, 1, 1, NULL, NULL),
    (1, 56, 16, 2, 1, NULL, NULL),
    (1, 56, 17, 3, 1, NULL, NULL),
    (1, 56, 1, 4, 1, 3, 6),
    (1, 56, 18, 3, 2, NULL, NULL),
    (1, 30, 19, 1, 2, NULL, NULL),
    (1, 30, 5, 2, 2, NULL, NULL),
    (1, 30, 5, 4, 2, NULL, NULL),
    (1, 30, 5, 3, 2, NULL, NULL),
    (1, 30, 5, 5, 2, NULL, NULL),
    (1, 6, 20, 1, 2, 33, NULL),
    (1, 6, 21, 2, 2, NULL, NULL),
    (1, 6, 19, 3, 2, NULL, NULL),
    (1, 6, 21, 4, 2, NULL, NULL),
    (1, 6, 5, 5, 2, NULL, NULL),
    (1, 32, 22, 2, 1, NULL, NULL),
    (1, 32, 23, 3, 2, NULL, NULL),
    (1, 32, 24, 4, 1, NULL, NULL),
    (1, 32, 25, 4, 2, NULL, NULL),
    (1, 32, 26, 5, 1, NULL, NULL),
    (1, 33, 27, 2, 2, NULL, NULL),
    (1, 33, 28, 3, 1, NULL, NULL),
    (1, 33, 27, 3, 2, NULL, NULL),
    (1, 33, 29, 4, 1, NULL, NULL),
    (1, 33, 5, 5, 1, NULL, NULL),
    (1, 16, 30, 1, 2, NULL, NULL),
    (1, 16, 29, 2, 1, NULL, NULL),
    (1, 16, 31, 2, 2, NULL, NULL);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 16, 32, 3, 2, NULL, NULL),
    (1, 16, 31, 4, 2, NULL, NULL),
    (1, 4, 30, 2, 2, NULL, NULL),
    (1, 4, 31, 3, 2, NULL, NULL),
    (1, 4, 30, 4, 2, NULL, NULL),
    (1, 4, 5, 5, 1, NULL, NULL),
    (1, 15, 19, 1, 1, NULL, NULL),
    (1, 15, 19, 2, 1, NULL, NULL),
    (1, 15, 19, 3, 1, NULL, NULL),
    (1, 15, 19, 4, 1, NULL, NULL),
    (1, 15, 19, 5, 1, NULL, NULL),
    (1, 34, 33, 1, 1, 17, 6),
    (1, 34, 4, 2, 1, 18, 6),
    (1, 34, 34, 3, 1, NULL, NULL),
    (1, 34, 35, 4, 2, 23, 6),
    (1, 22, 36, 1, 1, NULL, NULL),
    (1, 22, 36, 2, 1, NULL, NULL),
    (1, 22, 37, 3, 1, NULL, NULL),
    (1, 22, 37, 4, 1, NULL, NULL),
    (1, 22, 19, 5, 1, NULL, NULL),
    (1, 20, 38, 1, 1, NULL, NULL),
    (1, 20, 39, 2, 1, NULL, NULL),
    (1, 20, 22, 3, 1, NULL, NULL),
    (1, 20, 40, 4, 2, 22, 6),
    (1, 20, 41, 5, 1, NULL, NULL),
    (1, 35, 37, 2, 1, NULL, NULL),
    (1, 35, 40, 3, 1, 19, 3),
    (1, 35, 42, 4, 1, NULL, NULL),
    (1, 35, 40, 5, 2, 22, 6),
    (1, 62, 43, 2, 1, 7, 6),
    (1, 3, 44, 4, 1, NULL, NULL),
    (1, 45, 45, 4, 2, NULL, NULL),
    (1, 40, 46, 1, 2, NULL, NULL),
    (1, 40, 46, 2, 2, NULL, NULL),
    (1, 24, 5, 5, 1, NULL, NULL),
    (1, 61, 10, 4, 1, NULL, NULL),
    (1, 61, 10, 5, 1, NULL, NULL),
    (1, 10, 19, 1, 1, NULL, NULL),
    (1, 10, 19, 2, 1, NULL, NULL),
    (1, 11, 12, 2, 1, 4, 6),
    (1, 11, 4, 4, 1, NULL, NULL),
    (1, 11, 14, 5, 1, NULL, NULL),
    (1, 11, 19, 1, 1, NULL, NULL),
    (1, 11, 19, 3, 1, NULL, NULL),
    (1, 9, 47, 1, 1, NULL, NULL),
    (1, 9, 47, 2, 1, NULL, NULL),
    (1, 9, 47, 3, 1, NULL, NULL),
    (1, 9, 47, 4, 1, NULL, NULL),
    (1, 9, 47, 5, 1, NULL, NULL),
    (1, 55, 48, 1, 1, NULL, NULL);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 55, 49, 2, 1, NULL, NULL),
    (1, 55, 39, 3, 1, 19, 6),
    (1, 55, 50, 4, 1, NULL, NULL),
    (1, 55, 40, 5, 1, 22, 6),
    (1, 49, 47, 1, 1, NULL, NULL),
    (1, 49, 47, 2, 1, NULL, NULL),
    (1, 49, 51, 3, 1, 19, 6),
    (1, 49, 51, 4, 1, 19, 6),
    (1, 42, 52, 2, 1, NULL, NULL),
    (1, 42, 53, 1, 1, 12, 6),
    (1, 42, 54, 3, 2, NULL, NULL),
    (1, 42, 55, 4, 2, NULL, NULL),
    (1, 42, 56, 5, 2, NULL, NULL),
    (1, 8, 57, 1, 2, NULL, NULL),
    (1, 8, 41, 2, 2, 15, 6),
    (1, 8, 58, 3, 2, NULL, NULL),
    (1, 8, 59, 4, 1, NULL, NULL),
    (1, 8, 60, 5, 2, NULL, NULL),
    (1, 64, 39, 1, 1, 19, 6),
    (1, 64, 61, 2, 1, NULL, NULL),
    (1, 64, 33, 3, 2, 17, 3),
    (1, 64, 62, 4, 2, NULL, NULL),
    (1, 64, 63, 5, 1, NULL, NULL),
    (1, 5, 29, 1, 1, NULL, NULL),
    (1, 5, 62, 1, 2, NULL, NULL),
    (1, 5, 28, 2, 1, NULL, NULL),
    (1, 5, 64, 4, 1, NULL, NULL),
    (1, 5, 30, 5, 2, NULL, NULL),
    (1, 52, 49, 1, 1, NULL, NULL),
    (1, 52, 48, 2, 1, 19, 6),
    (1, 52, 65, 3, 1, NULL, NULL),
    (1, 52, 65, 4, 1, NULL, NULL),
    (1, 52, 42, 5, 1, 10, 6),
    (1, 46, 66, 1, 1, NULL, NULL),
    (1, 46, 34, 2, 1, 9, 6),
    (1, 46, 42, 3, 1, NULL, NULL),
    (1, 46, 67, 3, 2, NULL, NULL),
    (1, 46, 35, 4, 1, NULL, NULL),
    (1, 46, 13, 5, 1, NULL, NULL),
    (1, 28, 68, 1, 2, NULL, NULL),
    (1, 28, 69, 2, 1, NULL, NULL),
    (1, 28, 70, 3, 2, NULL, NULL),
    (1, 28, 71, 4, 1, NULL, NULL),
    (1, 28, 2, 5, 1, NULL, NULL),
    (1, 21, 72, 1, 1, NULL, NULL),
    (1, 21, 72, 2, 1, NULL, NULL),
    (1, 21, 19, 4, 1, NULL, NULL),
    (1, 21, 19, 5, 1, NULL, NULL),
    (1, 2, 73, 1, 1, 1, NULL),
    (1, 2, 73, 3, 1, 1, NULL);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 2, 74, 2, 1, 19, NULL),
    (1, 2, 74, 4, 1, 19, NULL),
    (1, 2, 73, 4, 1, 1, NULL),
    (1, 39, 75, 2, 1, 19, NULL),
    (1, 39, 40, 4, 1, 22, 6),
    (1, 39, 35, 5, 1, 19, 6),
    (1, 39, 33, 3, 2, 19, 3),
    (1, 39, 40, 3, 1, 22, 3),
    (1, 39, 35, 5, 2, 19, 3),
    (1, 1, 59, 1, 1, 14, 6),
    (1, 1, 44, 2, 1, 15, 6),
    (1, 1, 41, 3, 1, 15, 6),
    (1, 1, 59, 5, 1, 14, 6),
    (1, 1, 67, 4, 1, 13, 6),
    (1, 17, 76, 1, 2, 24, 6),
    (1, 17, 2, 2, 1, 26, 6),
    (1, 17, 77, 3, 1, 24, 6),
    (1, 17, 77, 3, 2, 24, 6),
    (1, 17, 69, 4, 1, 24, 6),
    (1, 17, 77, 5, 2, 24, 6),
    (1, 26, 42, 1, 1, 10, 6),
    (1, 26, 20, 2, 1, 33, 6),
    (1, 26, 13, 3, 1, 32, 6),
    (1, 26, 49, 4, 1, 11, 6),
    (1, 26, 20, 5, 1, 33, 6),
    (1, 18, 71, 1, 1, 25, 6),
    (1, 18, 54, 2, 2, 19, 6),
    (1, 18, 55, 3, 1, 19, 6),
    (1, 18, 78, 4, 1, 31, 6),
    (1, 18, 56, 4, 2, 25, 6),
    (1, 50, 69, 1, 1, 24, 6),
    (1, 50, 78, 2, 1, 31, 6),
    (1, 50, 71, 3, 1, 29, 6),
    (1, 50, 5, 5, 1, 19, 6),
    (1, 57, 43, 1, 1, 19, 6),
    (1, 57, 62, 2, 2, 32, 6),
    (1, 57, 63, 4, 1, 19, 6),
    (1, 57, 39, 5, 1, 19, 6),
    (1, 63, 78, 1, 1, 31, 6),
    (1, 63, 51, 2, 1, 19, 6),
    (1, 63, 58, 4, 2, 19, 6),
    (1, 63, 53, 5, 1, 19, 6),
    (1, 13, 67, 1, 2, 13, 6),
    (1, 13, 59, 2, 1, 14, 6),
    (1, 13, 58, 2, 2, 19, 3),
    (1, 13, 58, 3, 1, 19, 3),
    (1, 13, 41, 4, 1, 15, 6),
    (1, 13, 44, 5, 1, 19, 6),
    (1, 57, 53, 3, 1, 12, 6),
    (1, 51, 55, 1, 2, 29, 6);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 51, 71, 2, 1, 25, 6),
    (1, 51, 79, 2, 2, 19, 6),
    (1, 51, 78, 3, 1, 34, 6),
    (1, 51, 54, 4, 2, 43, 6),
    (1, 58, 80, 1, 1, 19, 6),
    (1, 58, 63, 2, 1, 44, 6),
    (1, 58, 63, 3, 1, 44, 6),
    (1, 58, 48, 4, 1, 44, 6),
    (1, 58, 5, 5, 1, 44, 6),
    (1, 7, 2, 1, 1, 26, 6),
    (1, 7, 76, 2, 2, 24, 6),
    (1, 7, 76, 4, 2, 24, 6),
    (1, 7, 70, 5, 2, 26, 6),
    (1, 36, 70, 1, 2, 19, 6),
    (1, 36, 68, 2, 2, 36, 6),
    (1, 36, 2, 3, 1, 26, 6),
    (1, 36, 81, 4, 1, 41, 6),
    (1, 36, 5, 5, 1, 19, 6),
    (1, 41, 67, 2, 2, 13, 3),
    (1, 41, 82, 4, 1, 19, 6),
    (1, 41, 6, 5, 1, 19, 6),
    (1, 47, 64, 1, 1, 35, 6),
    (1, 47, 82, 2, 1, 35, 6),
    (1, 47, 82, 3, 1, 35, 6),
    (1, 47, 53, 4, 2, 12, 6),
    (1, 47, 46, 5, 2, 19, 6),
    (1, 37, 42, 2, 1, 10, 6),
    (1, 37, 36, 3, 1, 8, 6),
    (1, 37, 30, 3, 2, 37, 6),
    (1, 37, 83, 5, 1, 9, 6),
    (1, 37, 66, 5, 2, 9, 6),
    (1, 19, 84, 1, 1, 38, 6),
    (1, 19, 85, 2, 2, 42, 6),
    (1, 19, 84, 3, 1, 38, 6),
    (1, 19, 56, 3, 2, 13, 6),
    (1, 19, 84, 4, 1, 38, 6),
    (1, 19, 18, 4, 2, 31, 6),
    (1, 19, 52, 5, 1, 27, 6),
    (1, 27, 52, 1, 1, 27, 6),
    (1, 27, 56, 1, 2, 19, 6),
    (1, 27, 84, 2, 1, 38, 6),
    (1, 27, 18, 2, 2, 31, 6),
    (1, 27, 85, 3, 1, 42, 6),
    (1, 27, 85, 4, 1, 42, 6),
    (1, 27, 85, 5, 1, 42, 6),
    (1, 44, 13, 1, 1, 32, 6),
    (1, 44, 54, 1, 2, 43, 6),
    (1, 44, 86, 2, 1, 2, 6),
    (1, 44, 68, 3, 2, 36, 6),
    (1, 44, 69, 5, 1, 24, 6);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 44, 55, 5, 2, 29, 6),
    (1, 59, 28, 1, 1, 28, 6),
    (1, 59, 31, 1, 2, 27, 6),
    (1, 59, 55, 2, 2, 29, 6),
    (1, 59, 69, 3, 1, 19, 6),
    (1, 59, 28, 4, 1, 28, 6),
    (1, 59, 78, 5, 1, 34, 6),
    (1, 14, 82, 1, 2, 35, 6),
    (1, 14, 87, 2, 1, 19, 6),
    (1, 14, 87, 1, 1, 19, 6),
    (1, 14, 62, 3, 2, 32, 6),
    (1, 14, 20, 4, 1, 33, 6),
    (1, 14, 88, 5, 1, 5, 6),
    (1, 29, 89, 1, 1, 40, 6),
    (1, 29, 90, 3, 1, 7, 6),
    (1, 29, 6, 3, 2, 7, 6),
    (1, 29, 91, 4, 2, 19, 6),
    (1, 29, 54, 5, 1, 43, 6),
    (1, 43, 13, 2, 1, 32, 6),
    (1, 43, 29, 3, 1, 19, 6),
    (1, 43, 46, 4, 2, 19, 6),
    (1, 43, 71, 5, 1, 25, 6),
    (1, 54, 23, 2, 2, 19, 6),
    (1, 54, 92, 3, 1, 30, 6),
    (1, 54, 11, 3, 2, 19, 6),
    (1, 54, 93, 4, 1, 19, 6),
    (1, 54, 29, 5, 1, 39, 6),
    (1, 54, 68, 5, 2, 36, 6),
    (1, 31, 41, 1, 1, 15, 6),
    (1, 31, 58, 1, 2, 19, 6),
    (1, 31, 94, 2, 1, 21, 6),
    (1, 31, 44, 3, 1, 14, 6),
    (1, 31, 95, 4, 1, 16, 6),
    (1, 31, 95, 5, 1, 16, 6),
    (1, 31, 67, 5, 2, 13, 6),
    (1, 38, 28, 5, 1, 28, 6),
    (1, 25, 94, 3, 1, 21, 6),
    (1, 25, 92, 5, 1, 30, 6),
    (1, 23, 76, 3, 1, 19, 6),
    (1, 23, 52, 4, 1, 27, 6),
    (1, 53, 96, 2, 1, 1, 6),
    (1, 53, 96, 3, 1, 19, 6),
    (1, 53, 96, 4, 1, 19, 6),
    (1, 53, 96, 5, 1, 19, 6),
    (1, 60, 96, 1, 1, 20, 6),
    (1, 60, 97, 2, 1, 20, 6),
    (1, 60, 59, 3, 1, 20, 3),
    (1, 60, 90, 4, 1, 7, 3),
    (1, 60, 6, 4, 2, 7, 3),
    (1, 60, 82, 5, 1, 35, 3);

INSERT INTO asignaciones (trimestre_id, instructor_id, ficha_id, dia_id, bloque_id, ambiente_id, horas_sesion) VALUES
    (1, 48, 37, 1, 1, 36, 6),
    (1, 48, 70, 2, 1, 26, 6),
    (1, 48, 87, 3, 1, 6, 6),
    (1, 48, 87, 4, 1, 6, 6),
    (1, 48, 62, 5, 1, 32, 6),
    (1, 48, 58, 5, 2, 32, 6),
    (1, 48, 98, 1, 2, 20, 6),
    (1, 12, 61, 1, 1, 33, 6),
    (1, 12, 92, 2, 1, 30, 6),
    (1, 12, 20, 3, 2, 33, 6),
    (1, 12, 66, 4, 1, 9, 6),
    (1, 12, 99, 4, 2, 9, 6),
    (1, 12, 37, 5, 1, 36, 6),
    (1, 34, 60, 5, 1, 19, 6);

-- ============================================================
-- VISTAS ÚTILES
-- ============================================================

-- Vista completa (equivalente al JSON original)
CREATE OR REPLACE VIEW v_programacion AS
SELECT
    a.id,
    t.descripcion       AS trimestre,
    i.nombre            AS instructor,
    f.codigo_sena       AS ficha_codigo,
    f.nombre            AS ficha_nombre,
    f.es_especial,
    d.nombre            AS dia,
    b.nombre            AS bloque,
    am.nombre           AS ambiente,
    a.horas_sesion
FROM asignaciones a
JOIN trimestres      t  ON t.id  = a.trimestre_id
JOIN instructores    i  ON i.id  = a.instructor_id
JOIN fichas          f  ON f.id  = a.ficha_id
JOIN dias_semana     d  ON d.id  = a.dia_id
JOIN bloques_horario b  ON b.id  = a.bloque_id
LEFT JOIN ambientes  am ON am.id = a.ambiente_id;

-- Carga semanal por instructor
CREATE OR REPLACE VIEW v_carga_instructor AS
SELECT
    i.nombre        AS instructor,
    t.descripcion   AS trimestre,
    COUNT(*)        AS total_sesiones,
    SUM(CASE WHEN f.es_especial = 0 THEN 1 ELSE 0 END) AS sesiones_dictado,
    SUM(CASE WHEN f.es_especial = 1 THEN 1 ELSE 0 END) AS otras_actividades
FROM asignaciones a
JOIN instructores    i ON i.id = a.instructor_id
JOIN trimestres      t ON t.id = a.trimestre_id
JOIN fichas          f ON f.id = a.ficha_id
GROUP BY i.id, t.id
ORDER BY i.nombre;

-- ============================================================
-- FIN DEL SCRIPT
-- ============================================================