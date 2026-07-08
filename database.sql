/*
BASE DE DATOS ANTERIOR
Se conserva como referencia, pero no debe ejecutarse porque contiene marcas
de Markdown y hashes iniciales que no corresponden a las contrasenas del README.

CREATE DATABASE IF NOT EXISTS peliculas_ds7;
USE peliculas_ds7;

-- ===========================
-- TABLA USUARIOS
-- ===========================

CREATE TABLE IF NOT EXISTS usuarios (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
rol ENUM('admin','usuario') DEFAULT 'usuario',
intentos_fallidos INT DEFAULT 0,
bloqueado_hasta DATETIME NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===========================
-- TABLA GENEROS
-- ===========================

CREATE TABLE IF NOT EXISTS generos (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL
);

-- ===========================
-- TABLA PELICULAS
-- ===========================

CREATE TABLE IF NOT EXISTS peliculas (
id INT AUTO_INCREMENT PRIMARY KEY,
titulo VARCHAR(200) NOT NULL,
descripcion TEXT,
anio INT,
imagen VARCHAR(255),
id_genero INT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

```
CONSTRAINT fk_pelicula_genero
    FOREIGN KEY (id_genero)
    REFERENCES generos(id)
    ON DELETE CASCADE
```

);

-- ===========================
-- TABLA PREFERENCIAS
-- ===========================

CREATE TABLE IF NOT EXISTS preferencias (
id INT AUTO_INCREMENT PRIMARY KEY,
id_usuario INT NOT NULL,
id_genero INT NOT NULL,

```
CONSTRAINT fk_pref_usuario
    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON DELETE CASCADE,

CONSTRAINT fk_pref_genero
    FOREIGN KEY (id_genero)
    REFERENCES generos(id)
    ON DELETE CASCADE
```

);

-- ===========================
-- TABLA HISTORIAL
-- ===========================

CREATE TABLE IF NOT EXISTS historial (
id INT AUTO_INCREMENT PRIMARY KEY,
id_usuario INT NOT NULL,
id_pelicula INT NOT NULL,
fecha_vista DATETIME DEFAULT CURRENT_TIMESTAMP,

```
CONSTRAINT fk_hist_usuario
    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON DELETE CASCADE,

CONSTRAINT fk_hist_pelicula
    FOREIGN KEY (id_pelicula)
    REFERENCES peliculas(id)
    ON DELETE CASCADE
```

);

-- ===========================
-- TABLA CALIFICACIONES
-- ===========================

CREATE TABLE IF NOT EXISTS calificaciones (
id INT AUTO_INCREMENT PRIMARY KEY,
id_usuario INT NOT NULL,
id_pelicula INT NOT NULL,
puntuacion INT NOT NULL,
comentario TEXT,
fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

```
CONSTRAINT fk_cal_usuario
    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON DELETE CASCADE,

CONSTRAINT fk_cal_pelicula
    FOREIGN KEY (id_pelicula)
    REFERENCES peliculas(id)
    ON DELETE CASCADE
```

);

-- ===========================
-- DATOS INICIALES
-- ===========================

INSERT INTO generos (id, nombre)
VALUES
(1, 'Acción'),
(2, 'Comedia'),
(3, 'Drama'),
(4, 'Terror'),
(5, 'Ciencia Ficción');

INSERT INTO peliculas
(
id,
titulo,
descripcion,
anio,
imagen,
id_genero
)
VALUES
(
1,
'John Wick',
'Un asesino regresa a la acción.',
2014,
'johnwick.jpg',
1
),
(
2,
'Shrek',
'Un ogro vive aventuras.',
2001,
'shrek.jpg',
2
),
(
3,
'Titanic',
'Historia romántica en el Titanic.',
1997,
'titanic.jpg',
3
),
(
4,
'El Conjuro',
'Película de terror paranormal.',
2013,
'conjuro.jpg',
4
),
(
5,
'Interstellar',
'Viaje espacial para salvar la humanidad.',
2014,
'interstellar.jpg',
5
),
(
6,
'Batman',
'Bruce Wayne combate el crimen en Gotham.',
2022,
'batman.jpg',
1
);

INSERT INTO usuarios
(
    id,
    nombre,
    email,
    password,
    rol
)
VALUES
(
    1,
    'Administrador',
    'admin@ds7.com',
    '$2y$10$8Wq6vX9q8y0K2xV3YbXfV.9lL3N6HqH8xq9D7v4T8mYJ2xP1u9J6u',
    'admin'
),
(
    2,
    'Alejandro',
    'alejandro@test.com',
    '$2y$10$8Wq6vX9q8y0K2xV3YbXfV.9lL3N6HqH8xq9D7v4T8mYJ2xP1u9J6u',
    'usuario'
);
*/

-- ===========================
-- NUEVA BASE DE DATOS
-- ===========================

CREATE DATABASE IF NOT EXISTS peliculas_ds7
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE peliculas_ds7;

SET NAMES utf8mb4;

-- ===========================
-- TABLA USUARIOS
-- ===========================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','usuario') NOT NULL DEFAULT 'usuario',
    intentos_fallidos INT NOT NULL DEFAULT 0,
    bloqueado_hasta DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_usuarios_email (email),
    INDEX idx_usuarios_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- TABLA GENEROS
-- ===========================

CREATE TABLE IF NOT EXISTS generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- TABLA PELICULAS
-- ===========================

CREATE TABLE IF NOT EXISTS peliculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    anio INT,
    imagen VARCHAR(255),
    id_genero INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_pelicula_genero
        FOREIGN KEY (id_genero)
        REFERENCES generos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_peliculas_titulo (titulo),
    INDEX idx_peliculas_anio (anio),
    INDEX idx_peliculas_genero (id_genero)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- TABLA PREFERENCIAS
-- ===========================

CREATE TABLE IF NOT EXISTS preferencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_genero INT NOT NULL,

    CONSTRAINT fk_pref_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_pref_genero
        FOREIGN KEY (id_genero)
        REFERENCES generos(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_preferencia_usuario_genero
        UNIQUE (id_usuario, id_genero)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- TABLA HISTORIAL
-- ===========================

CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_pelicula INT NOT NULL,
    fecha_vista DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_hist_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_hist_pelicula
        FOREIGN KEY (id_pelicula)
        REFERENCES peliculas(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    INDEX idx_historial_usuario_fecha (id_usuario, fecha_vista),
    INDEX idx_historial_pelicula (id_pelicula)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- TABLA CALIFICACIONES
-- ===========================

CREATE TABLE IF NOT EXISTS calificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_pelicula INT NOT NULL,
    puntuacion INT NOT NULL,
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cal_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_cal_pelicula
        FOREIGN KEY (id_pelicula)
        REFERENCES peliculas(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_calificacion_usuario_pelicula
        UNIQUE (id_usuario, id_pelicula),

    CONSTRAINT chk_calificacion_puntuacion
        CHECK (puntuacion BETWEEN 1 AND 5),

    INDEX idx_calificaciones_pelicula_fecha (id_pelicula, fecha),
    INDEX idx_calificaciones_usuario (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- DATOS INICIALES
-- ===========================

INSERT INTO generos (id, nombre)
VALUES
    (1, 'Acción'),
    (2, 'Comedia'),
    (3, 'Drama'),
    (4, 'Terror'),
    (5, 'Ciencia Ficción')
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre);

INSERT INTO peliculas
    (id, titulo, descripcion, anio, imagen, id_genero)
VALUES
    (1, 'John Wick', 'Un asesino regresa a la acción.', 2014, 'johnwick.jpg', 1),
    (2, 'Shrek', 'Un personaje vive aventuras cómicas.', 2001, 'shrek.jpg', 2),
    (3, 'Titanic', 'Historia romántica en el Titanic.', 1997, 'titanic.jpg', 3),
    (4, 'El Conjuro', 'Película de terror paranormal.', 2013, 'conjuro.jpg', 4),
    (5, 'Interstellar', 'Viaje espacial para salvar la humanidad.', 2014, 'interstellar.jpg', 5),
    (6, 'Batman', 'Bruce Wayne combate el crimen en Gotham.', 2022, 'batman.jpg', 1)
ON DUPLICATE KEY UPDATE
    titulo = VALUES(titulo),
    descripcion = VALUES(descripcion),
    anio = VALUES(anio),
    imagen = VALUES(imagen),
    id_genero = VALUES(id_genero);

INSERT INTO usuarios
    (id, nombre, email, password, rol)
VALUES
    (
        1,
        'Administrador',
        'admin@ds7.com',
        '$2y$10$CsTPajD8bdJwe7umAbgCkuqvNlLde481yYvCAMehiiI.c2.bNAB9C',
        'admin'
    ),
    (
        2,
        'Alejandro',
        'alejandro@test.com',
        '$2y$10$PghhewJzaJXFTSVSQUUo1Oid.BDrp8Y.BXUT.MxnduX47XdDnBBjO',
        'usuario'
    )
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    email = VALUES(email),
    password = VALUES(password),
    rol = VALUES(rol),
    intentos_fallidos = 0,
    bloqueado_hasta = NULL;
