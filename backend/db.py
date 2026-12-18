"""Conexión a SQLite, contraseñas y datos de partida.

Para empezar de cero: docker compose exec api python db.py
"""
import hashlib
import json
import secrets
import sqlite3
from contextlib import contextmanager
from pathlib import Path

CARPETA = Path(__file__).parent
RUTA_DB = CARPETA / "datos" / "gimnasio.db"


@contextmanager
def conexion():
    con = sqlite3.connect(RUTA_DB)
    con.row_factory = sqlite3.Row
    con.execute("PRAGMA foreign_keys = ON")
    try:
        with con:  # commit si todo va bien, rollback si hay un error
            yield con
    finally:
        con.close()


def cifrar(password: str, sal: bytes | None = None) -> str:
    sal = sal or secrets.token_bytes(16)
    resumen = hashlib.scrypt(password.encode(), salt=sal, n=2**14, r=8, p=1)
    return f"{sal.hex()}:{resumen.hex()}"


def comprobar(password: str, guardado: str) -> bool:
    sal = bytes.fromhex(guardado.split(":")[0])
    return secrets.compare_digest(cifrar(password, sal), guardado)


def crear():
    RUTA_DB.unlink(missing_ok=True)
    datos = json.loads((CARPETA / "datos" / "ejercicios.json").read_text())
    with conexion() as con:
        con.executescript((CARPETA / "schema.sql").read_text())
        for m in datos["musculos"]:
            con.execute("INSERT INTO musculo (id, nombre, zona_svg) VALUES (:id, :nombre, :zona_svg)", m)
        for e in datos["ejercicios"]:
            cur = con.execute(
                "INSERT INTO ejercicio (nombre, equipamiento, instrucciones, carpeta) "
                "VALUES (:nombre, :equipamiento, :instrucciones, :animacion)", e)
            for m in e["musculos"]:
                con.execute("INSERT INTO ejercicio_musculo VALUES (?, ?, ?)",
                            (cur.lastrowid, m["id"], m["tipo"]))
        # Usuarios de prueba. Solo para clase: en un proyecto real no se hace así.
        for usuario, nombre, rol in (("admin", "Recepción", "admin"),
                                     ("ana", "Ana (prueba)", "socio"),
                                     ("rocky", "Rocky (prueba)", "socio")):
            con.execute("INSERT INTO socio (usuario, nombre, password_hash, rol) VALUES (?, ?, ?, ?)",
                        (usuario, nombre, cifrar("gimnasio"), rol))


def preparar():
    """Crea la base de datos solo si todavía no existe."""
    if not RUTA_DB.exists():
        crear()


if __name__ == "__main__":
    crear()
    print("Base de datos creada.")
