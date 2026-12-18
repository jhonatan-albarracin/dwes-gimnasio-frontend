"""El taller: la carpeta de trabajo temas/, donde se crea un tema antes de publicarlo."""
import base64
import shutil

from fastapi import APIRouter, Depends, HTTPException, Response, UploadFile
from pydantic import BaseModel, Field

import temas
from modelos import Error
from seguridad import SOLO_ADMIN, admin_actual

BORRADORES = temas.CARPETA / "mis-temas"

router = APIRouter(prefix="/admin/taller", tags=["Temas"], dependencies=[Depends(admin_actual)], responses=SOLO_ADMIN)


class Nuevo(BaseModel):
    slug: str
    base: str = "basico"


class Ficheros(BaseModel):
    design: str = Field(max_length=temas.MAXIMOS["DESIGN.md"])
    theme: str = Field(max_length=temas.MAXIMOS["theme.css"])


class Publicacion(BaseModel):
    revisado: bool


def carpeta(slug: str):
    ruta = BORRADORES / slug
    if not temas.SLUG.match(slug) or not ruta.is_dir():
        raise HTTPException(404, "No existe ese borrador")
    return ruta


def resumen(ruta) -> dict:
    informe = temas.informe(ruta)
    return {"slug": ruta.name, "valido": all(r["estado"] != "falla" for r in informe), "informe": informe}


@router.get("", summary="Borradores de temas")
def listar():
    return [resumen(d) for d in sorted(BORRADORES.iterdir()) if d.is_dir() and temas.SLUG.match(d.name)]


@router.post("", summary="Empezar un tema a partir de otro", status_code=201,
             responses={422: {"model": Error, "description": "Nombre no válido o ya usado"}})
def crear(datos: Nuevo):
    destino = BORRADORES / datos.slug
    if not temas.SLUG.match(datos.slug) or datos.slug in temas.DE_SERIE:
        raise HTTPException(422, "Usa minúsculas, números y guiones. «basico» y «neon» ya están cogidos")
    if destino.exists():
        raise HTTPException(422, "Ya tienes un borrador con ese nombre")
    if not temas.SLUG.match(datos.base) or not (temas.TEMAS / datos.base).is_dir():
        raise HTTPException(422, "No existe el tema de partida")
    shutil.copytree(temas.TEMAS / datos.base, destino)
    temas.devolver(destino)
    return {"slug": datos.slug}


@router.get("/{slug}", summary="Un borrador: ficheros, revisión y vista previa")
def ver(slug: str):
    ruta = carpeta(slug)
    design, theme = temas.leer(ruta, "DESIGN.md"), temas.leer(ruta, "theme.css")
    # La vista previa funciona aunque fallen los revisores, pero nunca con CSS fuera del contrato
    try:
        datos = temas.leer_tokens(design)
        css = None if temas.revisar(datos) else temas.a_css(datos, "" if temas.revisar_css(theme) else theme)
    except ValueError:
        css = None
    imagenes = {}
    for cual in ("logo", "favicon"):
        nombre = temas.fichero_de(ruta, cual)
        if nombre and (ruta / nombre).stat().st_size <= temas.MAXIMOS[cual]:
            tipo = "image/svg+xml" if nombre.endswith("svg") else "image/png"
            imagenes[cual] = f"data:{tipo};base64,{base64.b64encode((ruta / nombre).read_bytes()).decode()}"
        else:
            imagenes[cual] = None
    return {**resumen(ruta), "design": design, "theme": theme, "css": css, **imagenes}


@router.put("/{slug}", summary="Guardar los ficheros de un borrador", status_code=204)
def guardar(slug: str, datos: Ficheros):
    ruta = carpeta(slug)
    for nombre, texto in (("DESIGN.md", datos.design), ("theme.css", datos.theme)):
        fichero = ruta / nombre
        if texto.strip():
            fichero.write_text(texto.replace("\r\n", "\n"), encoding="utf-8")
            temas.devolver(fichero)
        elif nombre == "theme.css":
            fichero.unlink(missing_ok=True)


@router.post("/{slug}/imagen/{cual}", summary="Subir el logo o el favicon", status_code=204,
             responses={422: {"model": Error, "description": "No es un SVG o PNG pequeño"}})
def imagen(slug: str, cual: str, fichero: UploadFile):
    ruta = carpeta(slug)
    if cual not in ("logo", "favicon"):
        raise HTTPException(404, "Solo logo o favicon")
    contenido = fichero.file.read(temas.MAXIMOS[cual] + 1)
    if contenido.startswith(b"\x89PNG"):
        extension = "png"
    elif contenido.lstrip().startswith(b"<") and b"<svg" in contenido:
        extension = "svg"
    else:
        raise HTTPException(422, "Tiene que ser un SVG o un PNG")
    if len(contenido) > temas.MAXIMOS[cual]:
        raise HTTPException(422, f"Pesa demasiado (máximo {temas.MAXIMOS[cual] // 1000} KB)")
    for e in temas.IMAGENES:
        (ruta / f"{cual}.{e}").unlink(missing_ok=True)
    (ruta / f"{cual}.{extension}").write_bytes(contenido)
    temas.devolver(ruta / f"{cual}.{extension}")


@router.get("/{slug}/zip", summary="Empaquetar un borrador")
def empaquetar(slug: str):
    carpeta(slug)
    return Response(temas.empaquetar(slug, BORRADORES), media_type="application/zip",
                    headers={"Content-Disposition": f'attachment; filename="{slug}.zip"'})


@router.post("/{slug}/publicar", summary="Publicar un borrador ya revisado", status_code=204,
             responses={422: {"model": Error, "description": "No pasa las revisiones"}})
def publicar(slug: str, datos: Publicacion):
    carpeta(slug)
    if not datos.revisado:
        raise HTTPException(422, "Falta tu revisión: marca las comprobaciones a mano")
    try:
        temas.instalar(temas.empaquetar(slug, BORRADORES), f"{slug}.zip")
    except ValueError as error:
        raise HTTPException(422, str(error))
