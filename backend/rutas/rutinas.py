from fastapi import APIRouter, Depends, HTTPException

import db
from modelos import Rutina, RutinaEntrada
from rutas.ejercicios import a_ejercicio
from seguridad import NO_EXISTE, SIN_SESION, usuario_actual

router = APIRouter(prefix="/rutinas", tags=["Mis rutinas"])


def leer(con, rutina_id: int, socio_id: int) -> dict:
    r = con.execute("SELECT id, nombre FROM rutina WHERE id = ? AND socio_id = ?",
                    (rutina_id, socio_id)).fetchone()
    if not r:
        raise HTTPException(404, "Esa rutina no existe")
    filas = con.execute("""
        SELECT e.*, re.series, re.repeticiones
        FROM rutina_ejercicio re
        JOIN ejercicio e ON e.id = re.ejercicio_id
        WHERE re.rutina_id = ?
        ORDER BY re.orden
    """, (rutina_id,)).fetchall()
    return {**dict(r), "ejercicios": [a_ejercicio(con, f) for f in filas]}


def guardar_ejercicios(con, rutina_id: int, ejercicios):
    # Un ejercicio dado de baja se puede conservar, pero no añadir
    ya = {f[0] for f in con.execute("SELECT ejercicio_id FROM rutina_ejercicio WHERE rutina_id = ?", (rutina_id,))}
    con.execute("DELETE FROM rutina_ejercicio WHERE rutina_id = ?", (rutina_id,))
    for orden, e in enumerate(ejercicios):
        fila = con.execute("SELECT activo FROM ejercicio WHERE id = ?", (e.ejercicio_id,)).fetchone()
        if not fila or (not fila["activo"] and e.ejercicio_id not in ya):
            raise HTTPException(422, f"El ejercicio {e.ejercicio_id} no existe")
        con.execute("INSERT INTO rutina_ejercicio VALUES (?, ?, ?, ?, ?)",
                    (rutina_id, e.ejercicio_id, e.series, e.repeticiones, orden))


@router.get("", summary="Listar mis rutinas", response_model=list[Rutina], responses=SIN_SESION)
def listar(usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        ids = con.execute("SELECT id FROM rutina WHERE socio_id = ? ORDER BY id", (usuario["id"],)).fetchall()
        return [leer(con, f["id"], usuario["id"]) for f in ids]


@router.post("", summary="Crear una rutina", status_code=201, response_model=Rutina, responses=SIN_SESION)
def crear(datos: RutinaEntrada, usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        cur = con.execute("INSERT INTO rutina (socio_id, nombre) VALUES (?, ?)", (usuario["id"], datos.nombre))
        guardar_ejercicios(con, cur.lastrowid, datos.ejercicios)
        return leer(con, cur.lastrowid, usuario["id"])


@router.get("/{rutina_id}", summary="Ver una de mis rutinas", response_model=Rutina,
            responses={**SIN_SESION, **NO_EXISTE})
def ver(rutina_id: int, usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        return leer(con, rutina_id, usuario["id"])


@router.put("/{rutina_id}", summary="Cambiar una de mis rutinas", response_model=Rutina,
            responses={**SIN_SESION, **NO_EXISTE})
def cambiar(rutina_id: int, datos: RutinaEntrada, usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        leer(con, rutina_id, usuario["id"])  # 404 si no es suya
        con.execute("UPDATE rutina SET nombre = ? WHERE id = ?", (datos.nombre, rutina_id))
        guardar_ejercicios(con, rutina_id, datos.ejercicios)
        return leer(con, rutina_id, usuario["id"])


@router.delete("/{rutina_id}", summary="Borrar una de mis rutinas", status_code=204,
               responses={**SIN_SESION, **NO_EXISTE})
def borrar(rutina_id: int, usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        leer(con, rutina_id, usuario["id"])
        con.execute("DELETE FROM rutina WHERE id = ?", (rutina_id,))
