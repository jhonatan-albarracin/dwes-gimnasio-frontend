"""Quién está llamando y qué puede hacer."""
from fastapi import Depends, HTTPException
from fastapi.security import HTTPAuthorizationCredentials, HTTPBearer

import db
from modelos import Error

bearer = HTTPBearer(auto_error=False)

SIN_SESION = {401: {"model": Error, "description": "Falta el token o no es válido"}}
SOLO_ADMIN = {**SIN_SESION, 403: {"model": Error, "description": "Solo para el personal del gimnasio"}}
NO_EXISTE = {404: {"model": Error, "description": "No existe, o no es tuyo"}}


def usuario_actual(cred: HTTPAuthorizationCredentials | None = Depends(bearer)) -> dict:
    if cred:
        with db.conexion() as con:
            fila = con.execute("SELECT id, usuario, nombre, rol FROM socio WHERE token = ? AND activo = 1",
                               (cred.credentials,)).fetchone()
        if fila:
            return dict(fila)
    raise HTTPException(401, "Tienes que iniciar sesión")


def admin_actual(usuario: dict = Depends(usuario_actual)) -> dict:
    if usuario["rol"] != "admin":
        raise HTTPException(403, "Solo para el personal del gimnasio")
    return usuario
