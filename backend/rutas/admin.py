"""Lo que solo puede hacer el personal del gimnasio. Todo exige rol admin."""
import secrets
import sqlite3

from fastapi import APIRouter, Depends, HTTPException, UploadFile

import db
from modelos import Ejercicio, EjercicioEntrada, Error, Resumen, Socio, SocioCambios, SocioNuevo
from rutas.ejercicios import MEDIA, a_ejercicio
from seguridad import NO_EXISTE, SOLO_ADMIN, admin_actual

router = APIRouter(prefix="/admin", tags=["Gestión del gimnasio"],
                   dependencies=[Depends(admin_actual)], responses=SOLO_ADMIN)

MAXIMO_IMAGEN = 2 * 1024 * 1024
SELECT_SOCIO = """SELECT s.id, s.usuario, s.nombre, s.rol, s.activo,
                  (SELECT COUNT(*) FROM rutina r WHERE r.socio_id = s.id) AS rutinas
                  FROM socio s"""


@router.get("/resumen", summary="Cifras generales", response_model=Resumen)
def resumen():
    with db.conexion() as con:
        cuenta = lambda sql: con.execute(sql).fetchone()[0]
        return {
            "socios_activos": cuenta("SELECT COUNT(*) FROM socio WHERE activo = 1 AND rol = 'socio'"),
            "ejercicios_activos": cuenta("SELECT COUNT(*) FROM ejercicio WHERE activo = 1"),
            "rutinas": cuenta("SELECT COUNT(*) FROM rutina"),
        }


def leer_socio(con, socio_id: int) -> dict:
    fila = con.execute(SELECT_SOCIO + " WHERE s.id = ?", (socio_id,)).fetchone()
    if not fila:
        raise HTTPException(404, "Ese usuario no existe")
    return dict(fila)


@router.get("/socios", summary="Listar usuarios", response_model=list[Socio])
def socios():
    with db.conexion() as con:
        return [dict(f) for f in con.execute(SELECT_SOCIO + " ORDER BY s.nombre").fetchall()]


@router.get("/socios/{socio_id}", summary="Ver un usuario", response_model=Socio, responses=NO_EXISTE)
def ver_socio(socio_id: int):
    with db.conexion() as con:
        return leer_socio(con, socio_id)


@router.post("/socios", summary="Dar de alta un usuario", status_code=201, response_model=Socio,
             responses={409: {"model": Error, "description": "El nombre de usuario ya existe"}})
def alta_socio(datos: SocioNuevo):
    with db.conexion() as con:
        try:
            cur = con.execute("INSERT INTO socio (usuario, nombre, password_hash, rol) VALUES (?, ?, ?, ?)",
                              (datos.usuario, datos.nombre, db.cifrar(datos.password), datos.rol))
        except sqlite3.IntegrityError:
            raise HTTPException(409, f"Ya existe el usuario {datos.usuario}")
        return leer_socio(con, cur.lastrowid)


@router.put("/socios/{socio_id}", summary="Cambiar o dar de baja un usuario", response_model=Socio,
            responses={**NO_EXISTE, 409: {"model": Error, "description": "No puedes quitarte el acceso"}})
def cambiar_socio(socio_id: int, datos: SocioCambios, admin: dict = Depends(admin_actual)):
    if socio_id == admin["id"] and (not datos.activo or datos.rol != "admin"):
        raise HTTPException(409, "No puedes darte de baja ni quitarte el rol a ti")
    with db.conexion() as con:
        leer_socio(con, socio_id)
        con.execute("UPDATE socio SET nombre = ?, rol = ?, activo = ? WHERE id = ?",
                    (datos.nombre, datos.rol, datos.activo, socio_id))
        if datos.password:
            con.execute("UPDATE socio SET password_hash = ? WHERE id = ?", (db.cifrar(datos.password), socio_id))
        if socio_id != admin["id"] and (datos.password or not datos.activo):
            con.execute("UPDATE socio SET token = NULL WHERE id = ?", (socio_id,))
        return leer_socio(con, socio_id)


def leer_ejercicio(con, ejercicio_id: int) -> dict:
    fila = con.execute("SELECT * FROM ejercicio WHERE id = ?", (ejercicio_id,)).fetchone()
    if not fila:
        raise HTTPException(404, "Ese ejercicio no existe")
    return a_ejercicio(con, fila)


def guardar_musculos(con, ejercicio_id: int, musculos):
    con.execute("DELETE FROM ejercicio_musculo WHERE ejercicio_id = ?", (ejercicio_id,))
    for m in musculos:
        try:
            con.execute("INSERT INTO ejercicio_musculo VALUES (?, ?, ?)", (ejercicio_id, m.musculo_id, m.tipo))
        except sqlite3.IntegrityError:
            raise HTTPException(422, f"El músculo {m.musculo_id} no existe")


@router.get("/ejercicios", summary="Listar ejercicios, también los de baja", response_model=list[Ejercicio])
def ejercicios():
    with db.conexion() as con:
        return [a_ejercicio(con, f) for f in con.execute("SELECT * FROM ejercicio ORDER BY nombre").fetchall()]


@router.get("/ejercicios/{ejercicio_id}", summary="Ver un ejercicio", response_model=Ejercicio,
            responses=NO_EXISTE)
def ver_ejercicio(ejercicio_id: int):
    with db.conexion() as con:
        return leer_ejercicio(con, ejercicio_id)


@router.post("/ejercicios", summary="Dar de alta un ejercicio", status_code=201, response_model=Ejercicio)
def alta_ejercicio(datos: EjercicioEntrada):
    with db.conexion() as con:
        cur = con.execute("INSERT INTO ejercicio (nombre, equipamiento, instrucciones, activo) VALUES (?, ?, ?, ?)",
                          (datos.nombre, datos.equipamiento, datos.instrucciones, datos.activo))
        guardar_musculos(con, cur.lastrowid, datos.musculos)
        return leer_ejercicio(con, cur.lastrowid)


@router.put("/ejercicios/{ejercicio_id}", summary="Cambiar o dar de baja un ejercicio",
            response_model=Ejercicio, responses=NO_EXISTE)
def cambiar_ejercicio(ejercicio_id: int, datos: EjercicioEntrada):
    with db.conexion() as con:
        leer_ejercicio(con, ejercicio_id)
        con.execute("UPDATE ejercicio SET nombre = ?, equipamiento = ?, instrucciones = ?, activo = ? WHERE id = ?",
                    (datos.nombre, datos.equipamiento, datos.instrucciones, datos.activo, ejercicio_id))
        guardar_musculos(con, ejercicio_id, datos.musculos)
        return leer_ejercicio(con, ejercicio_id)


def extension(contenido: bytes) -> str | None:
    """Mira los primeros bytes: no nos fiamos del nombre del fichero."""
    if contenido.startswith(b"\x89PNG\r\n\x1a\n"):
        return "png"
    if contenido.startswith(b"\xff\xd8\xff"):
        return "jpg"
    if contenido.startswith((b"GIF87a", b"GIF89a")):
        return "gif"
    if contenido[:4] == b"RIFF" and contenido[8:12] == b"WEBP":
        return "webp"
    return None


@router.post("/ejercicios/{ejercicio_id}/imagen", summary="Subir la imagen de un ejercicio",
             response_model=Ejercicio,
             responses={**NO_EXISTE, 422: {"model": Error, "description": "No es PNG, JPG, GIF o WEBP, o pesa más de 2 MB"}})
def subir_imagen(ejercicio_id: int, imagen: UploadFile):
    contenido = imagen.file.read(MAXIMO_IMAGEN + 1)
    tipo = extension(contenido)
    if not tipo or len(contenido) > MAXIMO_IMAGEN:
        raise HTTPException(422, "La imagen tiene que ser PNG, JPG, GIF o WEBP y pesar menos de 2 MB")
    with db.conexion() as con:
        leer_ejercicio(con, ejercicio_id)
        carpeta = f"subida-{secrets.token_hex(6)}"
        (MEDIA / carpeta).mkdir(parents=True)
        (MEDIA / carpeta / f"imagen.{tipo}").write_bytes(contenido)
        con.execute("UPDATE ejercicio SET carpeta = ? WHERE id = ?", (carpeta, ejercicio_id))
        return leer_ejercicio(con, ejercicio_id)
