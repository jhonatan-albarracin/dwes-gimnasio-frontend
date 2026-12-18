import secrets

from fastapi import APIRouter, Depends, HTTPException

import db
from modelos import CambioPassword, Credenciales, Error, Sesion, Usuario
from seguridad import SIN_SESION, usuario_actual

router = APIRouter(tags=["Sesión"])


@router.post("/login", summary="Iniciar sesión", response_model=Sesion,
             responses={401: {"model": Error, "description": "Usuario o contraseña incorrectos"}})
def login(datos: Credenciales):
    with db.conexion() as con:
        u = con.execute("SELECT * FROM socio WHERE usuario = ? AND activo = 1", (datos.usuario,)).fetchone()
        if not u or not db.comprobar(datos.password, u["password_hash"]):
            raise HTTPException(401, "Usuario o contraseña incorrectos")
        token = secrets.token_urlsafe(32)
        con.execute("UPDATE socio SET token = ? WHERE id = ?", (token, u["id"]))
    return {**dict(u), "token": token}


@router.post("/logout", summary="Cerrar sesión", status_code=204, responses=SIN_SESION)
def logout(usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        con.execute("UPDATE socio SET token = NULL WHERE id = ?", (usuario["id"],))


@router.get("/yo", summary="¿Quién soy?", response_model=Usuario, responses=SIN_SESION)
def yo(usuario: dict = Depends(usuario_actual)):
    return usuario


@router.put("/yo/password", summary="Cambiar mi contraseña", status_code=204,
            responses={**SIN_SESION, 400: {"model": Error, "description": "La contraseña actual no es esa"}})
def cambiar_password(datos: CambioPassword, usuario: dict = Depends(usuario_actual)):
    with db.conexion() as con:
        guardado = con.execute("SELECT password_hash FROM socio WHERE id = ?", (usuario["id"],)).fetchone()[0]
        if not db.comprobar(datos.actual, guardado):
            raise HTTPException(400, "La contraseña actual no es correcta")
        con.execute("UPDATE socio SET password_hash = ? WHERE id = ?", (db.cifrar(datos.nueva), usuario["id"]))
