from fastapi import APIRouter, HTTPException

import db
from modelos import Ejercicio, Error, Musculo

router = APIRouter(tags=["Ejercicios"])

MEDIA = db.CARPETA / "media"


def imagenes_de(carpeta: str | None) -> list[str]:
    if not carpeta:
        return []
    ficheros = sorted(f.name for f in (MEDIA / carpeta).glob("*") if f.is_file())
    if len(ficheros) == 3:  # las animaciones de partida van y vuelven
        ficheros.append(ficheros[1])
    return [f"/media/{carpeta}/{nombre}" for nombre in ficheros]


def a_ejercicio(con, fila) -> dict:
    musculos = con.execute("""
        SELECT m.id, m.nombre, m.zona_svg, em.tipo
        FROM ejercicio_musculo em
        JOIN musculo m ON m.id = em.musculo_id
        WHERE em.ejercicio_id = ?
        ORDER BY em.tipo, m.nombre
    """, (fila["id"],)).fetchall()
    return {**dict(fila), "imagenes": imagenes_de(fila["carpeta"]), "musculos": [dict(m) for m in musculos]}


@router.get("/ejercicios", summary="Listar ejercicios (con filtros)", response_model=list[Ejercicio])
def listar(musculo: int | None = None, equipamiento: str | None = None, buscar: str | None = None):
    sql, valores = "SELECT * FROM ejercicio e WHERE activo = 1", []
    if musculo:
        sql += " AND EXISTS (SELECT 1 FROM ejercicio_musculo WHERE ejercicio_id = e.id AND musculo_id = ?)"
        valores.append(musculo)
    if equipamiento:
        sql += " AND equipamiento = ?"
        valores.append(equipamiento)
    if buscar:
        sql += " AND nombre LIKE ?"
        valores.append(f"%{buscar}%")
    with db.conexion() as con:
        return [a_ejercicio(con, f) for f in con.execute(sql + " ORDER BY nombre", valores).fetchall()]


@router.get("/ejercicios/{ejercicio_id}", summary="Ver un ejercicio", response_model=Ejercicio,
            responses={404: {"model": Error, "description": "No existe"}})
def ver(ejercicio_id: int):
    with db.conexion() as con:
        fila = con.execute("SELECT * FROM ejercicio WHERE id = ? AND activo = 1", (ejercicio_id,)).fetchone()
        if not fila:
            raise HTTPException(404, "Ese ejercicio no existe")
        return a_ejercicio(con, fila)


@router.get("/musculos", summary="Listar músculos", response_model=list[Musculo])
def musculos():
    with db.conexion() as con:
        return [dict(f) for f in con.execute("SELECT * FROM musculo ORDER BY nombre").fetchall()]


@router.get("/equipamientos", summary="Listar tipos de equipamiento", response_model=list[str])
def equipamientos():
    with db.conexion() as con:
        filas = con.execute("SELECT DISTINCT equipamiento FROM ejercicio WHERE activo = 1 ORDER BY 1").fetchall()
        return [f[0] for f in filas]
