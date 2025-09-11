-- Script SQL completo mejorado - Cumple con 5NF

-- Tabla CARGOS
CREATE TABLE CARGOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cargo VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255)
);



-- Tabla FUNCIONARIOS (corregida - sin campos redundantes de destino)
CREATE TABLE FUNCIONARIOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    foto_perfil VARCHAR(255),
    primer_nombre VARCHAR(50) NOT NULL,
    segundo_nombre VARCHAR(50),
    primer_apellido VARCHAR(50) NOT NULL,
    segundo_apellido VARCHAR(50),
    numero_carnet VARCHAR(20) UNIQUE,
    expedido  VARCHAR(6) NOT NULL,
    sexo CHAR(1),
     grado_jerarquico VARCHAR(50) NOT NULL,
    direccion VARCHAR(100),
    numero_celular VARCHAR(20),
    correo_electronico VARCHAR(50),
    numero_escalafon VARCHAR(20),
    numero_cuenta_bancaria VARCHAR(20),
    jerarquia_id INT,
    estado_funcionario VARCHAR(60) NOT NULL,
    FOREIGN KEY (jerarquia_id) REFERENCES JERARQUIAS(id)
);

-- Tabla FUNCIONARIO_CARGOS (fusionada con información de área de trabajo)
CREATE TABLE FUNCIONARIO_CARGOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funcionario_id INT,
    cargo_id INT,
    tipo_area VARCHAR(60) NOT NULL,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id),
    FOREIGN KEY (cargo_id) REFERENCES CARGOS(id)
);

-- Tabla PERMISOS
CREATE TABLE PERMISOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_permiso VARCHAR(60) NOT NULL,
    fecha_inicio DATE,
    fecha_fin DATE,
    descripcion VARCHAR(255),
    funcionario_id INT,
    aprobado BOOLEAN DEFAULT FALSE,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla DOCUMENTOS
CREATE TABLE DOCUMENTOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento VARCHAR(50),
    ruta_documento VARCHAR(255),
    funcionario_id INT,
    aprobado BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla FALTAS_DISCIPLINARIAS
CREATE TABLE FALTAS_DISCIPLINARIAS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(60) NOT NULL,
    fecha DATE,
    funcionario_id INT,
    tipo_gravedad VARCHAR(60),
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla COMISIONES
CREATE TABLE COMISIONES (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(255),
    fecha_inicio DATE,
    fecha_fin DATE,
    funcionario_id INT,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla BAJAS_MEDICAS
CREATE TABLE BAJAS_MEDICAS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha_inicio DATE,
    fecha_fin DATE,
    tipo_baja VARCHAR(50),
    funcionario_id INT,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla SANCIONES (corregida - eliminado cargo_id redundante)
CREATE TABLE SANCIONES (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_sancion VARCHAR(60) NOT NULL,
    descripcion VARCHAR(255),
    fecha_inicio DATE,
    fecha_fin DATE,
    funcionario_id INT,
    activa BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla ROLES
CREATE TABLE ROLES (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(60) NOT NULL,
    descripcion VARCHAR(255)
);

-- Tabla USUARIOS
CREATE TABLE USUARIOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(30) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL,
    funcionario_id INT,
    rol_id INT,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id),
    FOREIGN KEY (rol_id) REFERENCES ROLES(id)
);

-- Tabla de Cambio de Destino (mejorada)
CREATE TABLE CAMBIO_DESTINO (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funcionario_id INT NOT NULL,
    unidad_destino VARCHAR(50) NOT NULL,
    fecha_destino DATE NOT NULL,
    destino_anterior VARCHAR(50),
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id),
    INDEX idx_funcionario_id (funcionario_id),
    INDEX idx_fecha_destino (fecha_destino)
);
-- Vistas útiles

-- Vista para obtener el destino actual activo de cada funcionario
CREATE VIEW VISTA_DESTINO_ACTUAL AS
SELECT 
    cd.funcionario_id,
    f.primer_nombre,
    f.primer_apellido,
    cd.unidad_destino,
    cd.fecha_destino
FROM CAMBIO_DESTINO cd
INNER JOIN FUNCIONARIOS f ON cd.funcionario_id = f.id
WHERE cd.activo = TRUE;

-- Vista para obtener el cargo actual de cada funcionario
CREATE VIEW VISTA_CARGO_ACTUAL AS
SELECT 
    fc.funcionario_id,
    f.primer_nombre,
    f.primer_apellido,
    c.nombre_cargo,
    fc.tipo_area
FROM FUNCIONARIO_CARGOS fc
INNER JOIN FUNCIONARIOS f ON fc.funcionario_id = f.id
INNER JOIN CARGOS c ON fc.cargo_id = c.id;

-- Vista para obtener sanciones con información del cargo actual
CREATE VIEW VISTA_SANCIONES_CON_CARGO AS
SELECT 
    s.id,
    s.tipo_sancion,
    s.descripcion,
    s.fecha_inicio,
    s.fecha_fin,
    s.activa,
    f.primer_nombre,
    f.primer_apellido,
    c.nombre_cargo
FROM SANCIONES s
INNER JOIN FUNCIONARIOS f ON s.funcionario_id = f.id
INNER JOIN FUNCIONARIO_CARGOS fc ON s.funcionario_id = fc.funcionario_id
INNER JOIN CARGOS c ON fc.cargo_id = c.id;



















-- Tabla CARGOS
CREATE TABLE CARGOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cargo VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255)
);



-- Tabla FUNCIONARIOS (corregida - sin campos redundantes de destino)
CREATE TABLE FUNCIONARIOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    primer_nombre VARCHAR(50) NOT NULL,
    segundo_nombre VARCHAR(50),
    primer_apellido VARCHAR(50) NOT NULL,
    segundo_apellido VARCHAR(50),
    numero_carnet VARCHAR(20) UNIQUE,
    expedido  ENUM('LP', 'OR', 'PT', 'CB', 'SC', 'CH', 'TJ', 'BN', 'PA') NOT NULL,
    sexo CHAR(1),
     grado_jerarquico VARCHAR(50) NOT NULL,
    direccion VARCHAR(100),
    numero_celular VARCHAR(20),
    correo_electronico VARCHAR(50),
    numero_escalafon VARCHAR(20),
    numero_cuenta_bancaria VARCHAR(20),
    jerarquia_id INT,
    estado_funcionario ENUM('Activo', 'Suspendido', 'baja medica', 'De vacaciones', 'En permiso', 'Baja definitiva'),
    FOREIGN KEY (jerarquia_id) REFERENCES JERARQUIAS(id)
);

-- Tabla FUNCIONARIO_CARGOS (fusionada con información de área de trabajo)
CREATE TABLE FUNCIONARIO_CARGOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funcionario_id INT,
    cargo_id INT,
    tipo_area ENUM('Operativo', 'Administrativo') NOT NULL,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id),
    FOREIGN KEY (cargo_id) REFERENCES CARGOS(id)
);

-- Tabla PERMISOS
CREATE TABLE PERMISOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_permiso ENUM('vacacion', 'pasaporte', 'nupcias', 'fallecimiento') NOT NULL,
    fecha_inicio DATE,
    fecha_fin DATE,
    descripcion VARCHAR(255),
    funcionario_id INT,
    aprobado BOOLEAN DEFAULT FALSE,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla DOCUMENTOS
CREATE TABLE DOCUMENTOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento VARCHAR(50),
    ruta_documento VARCHAR(255),
    funcionario_id INT,
    aprobado BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla FALTAS_DISCIPLINARIAS
CREATE TABLE FALTAS_DISCIPLINARIAS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion ENUM('Llamada de atencion', 'arresto') NOT NULL,
    fecha DATE,
    funcionario_id INT,
    tipo_gravedad ENUM('ART. 9', 'ART. 10', 'ART. 11'),
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla COMISIONES
CREATE TABLE COMISIONES (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(255),
    fecha_inicio DATE,
    fecha_fin DATE,
    funcionario_id INT,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla BAJAS_MEDICAS
CREATE TABLE BAJAS_MEDICAS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha_inicio DATE,
    fecha_fin DATE,
    tipo_baja VARCHAR(50),
    funcionario_id INT,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla SANCIONES (corregida - eliminado cargo_id redundante)
CREATE TABLE SANCIONES (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_sancion ENUM('Suspencion', 'baja definitiva') NOT NULL,
    descripcion VARCHAR(255),
    fecha_inicio DATE,
    fecha_fin DATE,
    funcionario_id INT,
    activa BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id)
);

-- Tabla ROLES
CREATE TABLE ROLES (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol ENUM('Usuario', 'administrador', 'super_administrador') NOT NULL,
    descripcion VARCHAR(255)
);

-- Tabla USUARIOS
CREATE TABLE USUARIOS (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(30) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL,
    funcionario_id INT,
    rol_id INT,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id),
    FOREIGN KEY (rol_id) REFERENCES ROLES(id)
);

-- Tabla de Cambio de Destino (mejorada)
CREATE TABLE CAMBIO_DESTINO (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funcionario_id INT NOT NULL,
    unidad_destino VARCHAR(50) NOT NULL,
    fecha_destino DATE NOT NULL,
    destino_anterior VARCHAR(50),
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (funcionario_id) REFERENCES FUNCIONARIOS(id),
    INDEX idx_funcionario_id (funcionario_id),
    INDEX idx_fecha_destino (fecha_destino)
);