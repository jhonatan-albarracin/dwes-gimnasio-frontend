from typing import Literal

from fastapi import APIRouter, Depends, HTTPException, Response, UploadFile
from fastapi.responses import FileResponse
from pydantic import BaseModel

import temas
from modelos import Error
from seguridad import SOLO_ADMIN, admin_actual

router = APIRouter(tags=["Temas"])
admin = APIRouter(prefix="/admin/temas", tags=["Temas"], dependencies=[Depends(admin_actual)], responses=SOLO_ADMIN)

App = Literal["socios", "admin"]


class Tema(BaseModel):
    slug: str
    nombre: str
    descripcion: str
    css: str
    logo: str | None
    favicon: str | None
    de_serie: bool


class ListaTemas(BaseModel):
    temas: list[Tema]
    activos: dict[str, str]


class Activacion(BaseModel):
    app: App
    slug: str


NO_HAY = {404: {"model": Error, "description": "No existe ese tema"}}


def buscar(slug: str) -> dict:
    tema = temas.cargar(slug)
    if not tema:
        raise HTTPException(404, "No existe ese tema")
    return tema


@router.get("/temas/activo/{app}", summary="El tema que usa ahora una web", response_model=Tema)
def activo(app: App):
    return temas.cargar(temas.activos()[app]) or buscar("basico")


@router.get("/temas/{slug}", summary="Ver un tema", response_model=Tema, responses=NO_HAY)
def ver(slug: str):
    return buscar(slug)


@router.get("/temas/{slug}/{fichero}", summary="Logo o favicon de un tema", responses=NO_HAY)
def imagen(slug: str, fichero: str):
    buscar(slug)
    ruta = temas.TEMAS / slug / fichero
    if fichero not in {f"{b}.{e}" for b in ("logo", "favicon") for e in temas.IMAGENES} or not ruta.is_file():
        raise HTTPException(404, "No existe ese fichero")
    # Un SVG puede llevar código: así el navegador no lo ejecuta aunque se abra directamente
    return FileResponse(ruta, headers={"Content-Security-Policy": "default-src 'none'; style-src 'unsafe-inline'; sandbox",
                                       "X-Content-Type-Options": "nosniff"})


@admin.get("", summary="Temas instalados y cuál usa cada web", response_model=ListaTemas)
def listar():
    return {"temas": temas.listar(), "activos": temas.activos()}


@admin.post("", summary="Subir un tema (ZIP)", status_code=201, response_model=Tema,
            responses={422: {"model": Error, "description": "El tema tiene errores"}})
def subir(fichero: UploadFile):
    contenido = fichero.file.read(600_001)
    if len(contenido) > 600_000:
        raise HTTPException(422, "El ZIP pesa demasiado (máximo 600 KB)")
    try:
        return buscar(temas.instalar(contenido, fichero.filename or "tema.zip"))
    except ValueError as error:
        raise HTTPException(422, str(error))


@admin.put("/activo", summary="Elegir el tema de una web", status_code=204, responses=NO_HAY)
def elegir(datos: Activacion):
    buscar(datos.slug)
    temas.activar(datos.app, datos.slug)


@admin.get("/{slug}/descargar", summary="Descargar un tema como ZIP", responses=NO_HAY)
def descargar(slug: str):
    buscar(slug)
    return Response(temas.empaquetar(slug), media_type="application/zip",
                    headers={"Content-Disposition": f'attachment; filename="{slug}.zip"'})


@admin.delete("/{slug}", summary="Borrar un tema", status_code=204,
              responses={**NO_HAY, 409: {"model": Error, "description": "Es de serie o está en uso"}})
def borrar(slug: str):
    buscar(slug)
    if slug in temas.DE_SERIE or slug in temas.activos().values():
        raise HTTPException(409, "No se puede borrar un tema de serie ni uno que esté en uso")
    temas.shutil.rmtree(temas.TEMAS / slug)
