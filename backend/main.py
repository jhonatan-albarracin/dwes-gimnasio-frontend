"""API de SacaPecho & GanaCulo. Aquí solo se montan las piezas."""
from contextlib import asynccontextmanager

from fastapi import FastAPI
from fastapi.staticfiles import StaticFiles

import db
from rutas import admin, ejercicios, rutinas, sesion, taller, temas


@asynccontextmanager
async def arranque(app: FastAPI):
    db.preparar()
    yield


app = FastAPI(
    title="SacaPecho & GanaCulo API",
    version="2.0.0",
    lifespan=arranque,
    description=(
        "La usan dos webs: la de los socios y la de gestión del gimnasio.\n\n"
        "**Cómo probarla:** `POST /login` con `ana` (socia) o `admin` (personal), "
        "contraseña `gimnasio`. Copia el `token` y pégalo en **Authorize**."
    ),
    openapi_tags=[
        {"name": "Estado", "description": "Comprobar que la API responde."},
        {"name": "Sesión", "description": "Entrar, salir y cambiar la contraseña."},
        {"name": "Ejercicios", "description": "Catálogo. Es público."},
        {"name": "Mis rutinas", "description": "Rutinas de quien ha entrado."},
        {"name": "Gestión del gimnasio", "description": "Solo con rol admin."},
        {"name": "Temas", "description": "El aspecto de las dos webs."},
    ],
)


@app.get("/salud", tags=["Estado"], summary="¿Está viva la API?")
def salud():
    return {"estado": "ok"}


for modulo in (sesion, ejercicios, rutinas, admin, temas):
    app.include_router(modulo.router)
app.include_router(temas.admin)
app.include_router(taller.router)

app.mount("/media", StaticFiles(directory=ejercicios.MEDIA), name="media")
