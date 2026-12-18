CREATE TABLE socio (
    id            INTEGER PRIMARY KEY,
    usuario       TEXT NOT NULL UNIQUE,
    nombre        TEXT NOT NULL,
    password_hash TEXT NOT NULL,
    rol           TEXT NOT NULL DEFAULT 'socio' CHECK (rol IN ('socio', 'admin')),
    activo        INTEGER NOT NULL DEFAULT 1,
    token         TEXT UNIQUE
);

CREATE TABLE ejercicio (
    id            INTEGER PRIMARY KEY,
    nombre        TEXT NOT NULL,
    equipamiento  TEXT NOT NULL,
    instrucciones TEXT NOT NULL,
    carpeta       TEXT,               -- carpeta de sus imágenes dentro de media/
    activo        INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE musculo (
    id       INTEGER PRIMARY KEY,
    nombre   TEXT NOT NULL,
    zona_svg TEXT NOT NULL
);

CREATE TABLE ejercicio_musculo (
    ejercicio_id INTEGER NOT NULL REFERENCES ejercicio(id),
    musculo_id   INTEGER NOT NULL REFERENCES musculo(id),
    tipo         TEXT NOT NULL CHECK (tipo IN ('principal', 'secundario')),
    PRIMARY KEY (ejercicio_id, musculo_id)
);

CREATE TABLE rutina (
    id       INTEGER PRIMARY KEY,
    socio_id INTEGER NOT NULL REFERENCES socio(id),
    nombre   TEXT NOT NULL
);

CREATE TABLE rutina_ejercicio (
    rutina_id    INTEGER NOT NULL REFERENCES rutina(id) ON DELETE CASCADE,
    ejercicio_id INTEGER NOT NULL REFERENCES ejercicio(id),
    series       INTEGER NOT NULL,
    repeticiones INTEGER NOT NULL,
    orden        INTEGER NOT NULL,
    PRIMARY KEY (rutina_id, ejercicio_id)
);
