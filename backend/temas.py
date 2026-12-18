"""Temas: leer, comprobar y convertir en CSS.

Un tema es una carpeta con:
  DESIGN.md      obligatorio: los tokens (colores, letra, esquinas) y su explicación
  logo.svg|png   opcional
  favicon.svg|png  opcional
  theme.css      opcional: retoques de diseño sobre las clases de las webs

Comprobar un tema desde la terminal:
  docker compose exec api python temas.py comprobar mis-temas/mi-tema
Volver al tema básico en las dos webs:
  docker compose exec api python temas.py reset
"""
import io
import json
import os
import re
import shutil
import sys
import zipfile
from pathlib import Path

import yaml

import revisores

CARPETA = Path(__file__).parent
TEMAS = CARPETA / "temas"
ACTIVOS = CARPETA / "datos" / "temas.json"
APPS = ("socios", "admin")
DE_SERIE = ("basico", "neon")

COLORES = ["background", "surface", "text", "muted", "border", "primary", "on-primary",
           "header", "on-header", "danger", "success", "media",
           "muscle-main", "muscle-secondary", "muscle-rest"]
IMAGENES = ("svg", "png")
MAXIMOS = {"DESIGN.md": 40_000, "theme.css": 30_000, "logo": 200_000, "favicon": 100_000}
# El contrato de theme.css: qué piezas se pueden tocar y con qué propiedades.
# Es una lista de lo PERMITIDO: ninguna sirve para esconder, tapar o sacar nada de la pantalla.
PIEZAS = ["app-header", "app-nav", "app-nav-fin", "logo", "titulo", "tarjeta", "campo", "tabla", "boton",
          "boton-principal", "boton-peligro", "aviso", "etiqueta", "enlace", "texto-suave", "zona-media",
          "musculo", "cuerpo-contorno"]
PROPIEDADES = re.compile(
    r"border(-(top|right|bottom|left))?(-(width|style|color|radius))?|border-(top|bottom)-(left|right)-radius|"
    r"box-shadow|font-(family|size|weight|style)|letter-spacing|text-(transform|align|decoration)|"
    r"margin(-(top|right|bottom|left))?|padding(-(top|right|bottom|left))?|gap|justify-content|align-items|"
    r"flex-direction|order")
PARTE = r"(\.(" + "|".join(PIEZAS) + r")|th|td|tr|a)(:hover)?"
SELECTOR = re.compile(rf"{PARTE}( +{PARTE})*")
SLUG = re.compile(r"^[a-z0-9][a-z0-9-]{1,30}$")


def leer_tokens(texto: str) -> dict:
    partes = re.match(r"\A---\r?\n(.*?)\r?\n---\r?\n", texto, re.S)
    if not partes:
        raise ValueError("DESIGN.md tiene que empezar con los tokens entre dos líneas ---")
    try:
        datos = yaml.safe_load(partes.group(1))
    except yaml.YAMLError as error:
        linea = getattr(getattr(error, "problem_mark", None), "line", None)
        raise ValueError(f"El YAML de DESIGN.md está mal escrito (línea {linea + 2 if linea is not None else '?'})")
    if not isinstance(datos, dict):
        raise ValueError("Los tokens de DESIGN.md no son una lista de nombre: valor")
    return datos


def revisar(datos: dict) -> list[str]:
    """Devuelve todos los errores a la vez, para no corregir de uno en uno."""
    errores = []
    grupo = lambda padre, nombre: padre.get(nombre) if isinstance(padre.get(nombre), dict) else {}
    if not isinstance(datos.get("name"), str) or not datos["name"].strip() or len(datos["name"]) > 40:
        errores.append("name: falta el nombre del tema (máximo 40 letras)")
    for modo in ("light", "dark"):
        colores = grupo(grupo(datos, "colors"), modo)
        for nombre in COLORES:
            valor = colores.get(nombre)
            if not (isinstance(valor, str) and re.fullmatch(r"#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})", valor)):
                errores.append(f"colors.{modo}.{nombre}: falta o no es un color como \"#1a2b3c\"")
    for nombre in ("body", "heading"):
        fuente = grupo(grupo(datos, "typography"), nombre).get("fontFamily")
        if not isinstance(fuente, str) or not re.fullmatch(r"[A-Za-z0-9 ,'\"-]{2,120}", fuente):
            errores.append(f"typography.{nombre}.fontFamily: falta o lleva caracteres raros")
    for nombre in ("sm", "md", "lg"):
        valor = grupo(datos, "rounded").get(nombre)
        if not isinstance(valor, str) or not re.fullmatch(r"\d{1,4}(\.\d+)?(px|rem|em)", valor):
            errores.append(f"rounded.{nombre}: falta o no es una medida como 8px")
    return errores


def revisar_css(css: str) -> list[str]:
    """theme.css solo puede decorar. Lo que no está en el contrato, se rechaza."""
    css = re.sub(r"/\*.*?\*/", " ", css, flags=re.S).lower()
    raros = [c for c in ("\\", "<", '"', "'", "@", "/*", "url(", "calc(") if c in css]
    if raros:
        return [f"theme.css no puede usar «{c}»" for c in raros]
    errores = []
    reglas = re.findall(r"([^{}]*)\{([^{}]*)\}", css)
    if re.sub(r"[^{}]*\{[^{}]*\}", "", css).strip():
        errores.append("theme.css está mal escrito: revisa las llaves { }")
    for selectores, cuerpo in reglas:
        for selector in selectores.split(","):
            if not SELECTOR.fullmatch(selector.strip()):
                errores.append(f"theme.css: «{selector.strip()}» no es una pieza que un tema pueda tocar")
        for linea in filter(str.strip, cuerpo.split(";")):
            propiedad, _, valor = (t.strip() for t in linea.partition(":"))
            if not PROPIEDADES.fullmatch(propiedad):
                errores.append(f"theme.css: «{propiedad}» no está permitida (podría romper la web o la lectura)")
            elif re.search(r"(^|[\s(,])-\.?\d", valor) or re.search(r"\d{4}", valor):
                errores.append(f"theme.css: «{propiedad}: {valor}» tiene un número negativo o demasiado grande")
            elif propiedad == "font-size" and not re.fullmatch(r"(1[2-9]|[2-4]\d)px|(0\.(7[5-9]|[89]\d*)|[1-3](\.\d+)?)r?em", valor):
                errores.append(f"theme.css: la letra va de 12px a 49px (has puesto «{valor}»)")
    return errores


def a_css(datos: dict, extra: str) -> str:
    def variables(modo):
        return "".join(f"--c-{n}:{datos['colors'][modo][n]};" for n in COLORES)
    letra = datos["typography"]
    comunes = (f"--fuente:{letra['body']['fontFamily']};--fuente-titulos:{letra['heading']['fontFamily']};"
               + "".join(f"--radio-{n}:{datos['rounded'][n]};" for n in ("sm", "md", "lg")))
    return (f":root{{color-scheme:light;{comunes}{variables('light')}}}\n"
            f":root[data-modo=\"oscuro\"]{{color-scheme:dark;{variables('dark')}}}\n{extra}")


def fichero_de(carpeta: Path, base: str) -> str | None:
    return next((f"{base}.{e}" for e in IMAGENES if (carpeta / f"{base}.{e}").is_file()), None)


def formato(carpeta: Path) -> list[str]:
    """Lo primero: que los ficheros existan, pesen poco y se puedan leer."""
    design = carpeta / "DESIGN.md"
    if not design.is_file():
        return ["Falta el fichero DESIGN.md"]
    errores = []
    for nombre, maximo in MAXIMOS.items():
        for f in carpeta.glob(nombre if "." in nombre else f"{nombre}.*"):
            if f.stat().st_size > maximo:
                errores.append(f"{f.name} pesa demasiado (máximo {maximo // 1000} KB)")
    if errores:
        return errores
    try:
        errores += revisar(leer_tokens(design.read_text(encoding="utf-8")))
    except (ValueError, UnicodeDecodeError) as error:
        errores.append(str(error))
    css = carpeta / "theme.css"
    if css.is_file():
        errores += revisar_css(css.read_text(encoding="utf-8", errors="replace"))
    return errores


def leer(carpeta: Path, nombre: str) -> str:
    return (carpeta / nombre).read_text(encoding="utf-8", errors="replace") if (carpeta / nombre).is_file() else ""


def informe(carpeta: Path) -> list[dict]:
    """El formato y, si está bien, los revisores WCAG y UI-UX."""
    errores = formato(carpeta)
    primero = {"id": "FORMATO", "revisor": "Formato", "criterio": "Contrato", "titulo": "Los ficheros cumplen el contrato",
               "estado": "falla" if errores else "pasa", "problemas": errores}
    if errores:
        return [primero]
    texto = leer(carpeta, "DESIGN.md")
    return [primero] + revisores.revisar(leer_tokens(texto), texto, leer(carpeta, "theme.css"), carpeta)


def comprobar(carpeta: Path) -> list[str]:
    """Solo lo que impide publicar."""
    return [f"{r['id']} ({r['criterio']}): {p}" for r in informe(carpeta) if r["estado"] == "falla" for p in r["problemas"]]


def cargar(slug: str) -> dict | None:
    carpeta = TEMAS / slug
    if not SLUG.match(slug) or not carpeta.is_dir() or comprobar(carpeta):
        return None
    datos = leer_tokens((carpeta / "DESIGN.md").read_text(encoding="utf-8"))
    extra = (carpeta / "theme.css").read_text(encoding="utf-8") if (carpeta / "theme.css").is_file() else ""
    url = lambda base: (f := fichero_de(carpeta, base)) and f"/temas/{slug}/{f}"
    return {"slug": slug, "nombre": datos["name"], "descripcion": str(datos.get("description", ""))[:200],
            "css": a_css(datos, extra), "logo": url("logo"), "favicon": url("favicon"),
            "de_serie": slug in DE_SERIE}


def listar() -> list[dict]:
    return [t for d in sorted(TEMAS.iterdir()) if d.is_dir() and (t := cargar(d.name))]


def activos() -> dict:
    guardado = json.loads(ACTIVOS.read_text()) if ACTIVOS.exists() else {}
    return {app: guardado.get(app, "basico") for app in APPS}


def activar(app: str, slug: str):
    ACTIVOS.write_text(json.dumps({**activos(), app: slug}))


def devolver(ruta: Path):
    """El contenedor escribe como root: deja cada fichero a nombre de quien es la carpeta."""
    dueño = CARPETA.joinpath("mis-temas").stat()
    for r in [ruta, *ruta.rglob("*")] if ruta.is_dir() else [ruta]:
        os.chown(r, dueño.st_uid, dueño.st_gid)


def instalar(contenido: bytes, nombre_zip: str) -> str:
    """Instala un tema desde un ZIP. Solo saca los ficheros que conoce, uno a uno."""
    try:
        z = zipfile.ZipFile(io.BytesIO(contenido))
        entradas = [i for i in z.infolist() if not i.is_dir() and "__MACOSX" not in i.filename]
    except zipfile.BadZipFile:
        raise ValueError("Eso no es un fichero ZIP")
    design = [i for i in entradas if i.filename.split("/")[-1] == "DESIGN.md"]
    if len(design) != 1:
        raise ValueError("El ZIP tiene que llevar un (solo un) DESIGN.md")
    raiz = design[0].filename[: -len("DESIGN.md")]
    slug = (raiz.rstrip("/").split("/")[-1] or Path(nombre_zip).stem).lower().replace("_", "-").replace(" ", "-")
    if not SLUG.match(slug):
        raise ValueError(f"«{slug}» no vale como nombre de carpeta: usa letras, números y guiones")
    if slug in DE_SERIE:
        raise ValueError(f"«{slug}» es un tema de serie. Ponle otro nombre a tu carpeta")
    permitidos = {"DESIGN.md", "theme.css"} | {f"{b}.{e}" for b in ("logo", "favicon") for e in IMAGENES}
    provisional = TEMAS / f".subida-{slug}"
    shutil.rmtree(provisional, ignore_errors=True)
    provisional.mkdir(parents=True)
    try:
        for i in entradas:
            nombre = i.filename[len(raiz):]
            if i.filename.startswith(raiz) and nombre in permitidos:
                maximo = MAXIMOS[nombre if nombre in MAXIMOS else nombre.split(".")[0]]
                if i.file_size > maximo:
                    raise ValueError(f"{nombre} pesa demasiado (máximo {maximo // 1000} KB)")
                (provisional / nombre).write_bytes(z.read(i))
        errores = comprobar(provisional)
        if errores:
            raise ValueError(". ".join(errores))
        shutil.rmtree(TEMAS / slug, ignore_errors=True)
        provisional.rename(TEMAS / slug)
        devolver(TEMAS / slug)
    finally:
        shutil.rmtree(provisional, ignore_errors=True)
    return slug


def empaquetar(slug: str, origen: Path = TEMAS) -> bytes:
    memoria = io.BytesIO()
    with zipfile.ZipFile(memoria, "w", zipfile.ZIP_DEFLATED) as z:
        permitidos = {"DESIGN.md", "theme.css"} | {f"{b}.{e}" for b in ("logo", "favicon") for e in IMAGENES}
        for f in sorted((origen / slug).iterdir()):
            if f.name in permitidos:
                z.write(f, f"{slug}/{f.name}")
    return memoria.getvalue()


if __name__ == "__main__":
    if sys.argv[1:2] == ["reset"]:
        ACTIVOS.unlink(missing_ok=True)
        print("Las dos webs vuelven al tema básico.")
    elif len(sys.argv) == 3 and sys.argv[1] == "comprobar":
        resultado = informe(Path(sys.argv[2]))
        for r in resultado:
            print(f"{ {'pasa': '✓', 'aviso': '!', 'falla': '✗'}[r['estado']]} {r['id']} ({r['criterio']}): {r['titulo']}")
            for p in r["problemas"]:
                print(f"    {p}")
        falla = any(r["estado"] == "falla" for r in resultado)
        print("✗ El tema no se puede publicar." if falla else "✓ El tema está bien.")
        sys.exit(1 if falla else 0)
    else:
        print(__doc__)
