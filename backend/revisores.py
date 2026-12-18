"""Revisores WCAG y UI-UX: todo tema tiene que pasarlos para poder publicarse.

Son normas deterministas: con los mismos ficheros dan siempre el mismo resultado.
Cada norma es una función que devuelve los problemas que encuentra (si no hay, pasa)
y una línea en la lista NORMAS. El texto de la función es la condición exacta.
Las que no bloquean solo avisan.

    python revisores.py       escribe la lista de normas
    python probar_normas.py   comprueba que cada norma detecta lo que dice
Cubren solo lo que se puede medir en un tema: no certifican que la web cumpla WCAG.
"""
import re

GENERICAS = ("serif", "sans-serif", "monospace", "system-ui", "ui-serif", "ui-sans-serif", "ui-monospace", "ui-rounded")
APARTADOS = ["Overview", "Colors", "Typography", "Layout", "Elevation & Depth", "Shapes", "Components", "Do's and Don'ts"]
# (letra, fondo)
PAREJAS = [("text", "background"), ("text", "surface"), ("muted", "surface"), ("muted", "background"),
           ("on-primary", "primary"), ("on-header", "header"), ("danger", "surface"), ("success", "surface"),
           ("danger", "background"), ("success", "background"), ("#ffffff", "media")]


def luminancia(color: str) -> float:
    h = color.lstrip("#")
    if len(h) == 3:
        h = "".join(c * 2 for c in h)
    canal = lambda v: v / 12.92 if v <= 0.04045 else ((v + 0.055) / 1.055) ** 2.4
    r, g, b = (canal(int(h[i:i + 2], 16) / 255) for i in (0, 2, 4))
    return 0.2126 * r + 0.7152 * g + 0.0722 * b


def contraste(a: str, b: str) -> float:
    claro, oscuro = sorted((luminancia(a), luminancia(b)), reverse=True)
    return (claro + 0.05) / (oscuro + 0.05)


def declaraciones(css: str):
    """(selector, propiedad, valor) de cada línea de theme.css."""
    css = re.sub(r"/\*.*?\*/", " ", css, flags=re.S).lower()
    for selector, cuerpo in re.findall(r"([^{}]*)\{([^{}]*)\}", css):
        for linea in filter(str.strip, cuerpo.split(";")):
            propiedad, _, valor = (t.strip() for t in linea.partition(":"))
            yield selector.strip(), propiedad, valor.removesuffix("!important").strip()


def medidas(valor: str):
    return [(float(n), u) for n, u in re.findall(r"(\d*\.?\d+)([a-z%]*)", re.sub(r"var\([^)]*\)", "", valor))]


def texto_se_lee(t):
    """4.5:1 o más, en claro y oscuro: text, muted, danger y success sobre background y surface; on-primary sobre primary; on-header sobre header; #ffffff sobre media."""
    for modo in ("light", "dark"):
        c = t["datos"]["colors"][modo]
        for letra, fondo in PAREJAS:
            r = contraste(c.get(letra, letra), c[fondo])
            if r < 4.5:
                yield f"modo {modo}: {letra} sobre {fondo} es {r:.1f}:1 y necesita 4.5:1"


def campos_con_borde(t):
    """theme.css no cambia ninguna propiedad border de .campo, salvo el radio."""
    for s, p, v in t["css"]:
        if re.search(r"\.campo\b", s) and p.startswith("border") and "radius" not in p:
            yield f"«{s} {{ {p} }}»: el borde de los campos no se toca (así se sabe dónde escribir)"


def enlaces_subrayados(t):
    """Si theme.css cambia text-decoration de .enlace, el valor incluye underline."""
    for s, p, v in t["css"]:
        if re.search(r"\.enlace\b", s) and p == "text-decoration" and "underline" not in v:
            yield f"«{s}»: un enlace no puede distinguirse solo por el color; déjalo subrayado"


def orden_igual(t):
    """theme.css no usa order ni valores terminados en -reverse."""
    for s, p, v in t["css"]:
        if p == "order" or "reverse" in v:
            yield f"«{s} {{ {p}: {v} }}»: el orden que se ve y el del teclado tienen que ser el mismo"


def letras_separadas(t):
    """letter-spacing es como mucho 0.3em, 0.3rem o 5px."""
    for s, p, v in t["css"]:
        if p == "letter-spacing" and any(n > {"em": 0.3, "rem": 0.3, "px": 5}.get(u, 0) for n, u in medidas(v)):
            yield f"«{s}»: letter-spacing {v} es demasiado (máximo 0.3em o 5px)"


def musculos_visibles(t):
    """muscle-main y muscle-secondary tienen 3:1 o más sobre muscle-rest."""
    for modo in ("light", "dark"):
        c = t["datos"]["colors"][modo]
        for nombre in ("muscle-main", "muscle-secondary"):
            r = contraste(c[nombre], c["muscle-rest"])
            if r < 3:
                yield f"modo {modo}: {nombre} sobre muscle-rest es {r:.1f}:1 (mejor 3:1)"


def letra_legible(t):
    """Cada font-family termina en una letra genérica y no usa cursive ni fantasy."""
    familias = [(f"typography.{n}", t["datos"]["typography"][n]["fontFamily"]) for n in ("body", "heading")]
    familias += [(f"theme.css {s}", v) for s, p, v in t["css"] if p == "font-family"]
    for donde, familia in familias:
        lista = [f.strip().strip("\"'").lower() for f in familia.split(",")]
        if lista[-1] not in GENERICAS:
            yield f"{donde}: termina con una letra genérica, como «serif» o «sans-serif»"
        if {"cursive", "fantasy"} & set(lista):
            yield f"{donde}: las letras cursive y fantasy cuestan de leer"


def modos_distintos(t):
    """Luminancia del fondo: 0.5 o más en claro y 0.2 o menos en oscuro."""
    c = t["datos"]["colors"]
    if luminancia(c["light"]["background"]) < 0.5:
        yield "el fondo del modo claro es oscuro"
    if luminancia(c["dark"]["background"]) > 0.2:
        yield "el fondo del modo oscuro es claro"


def huecos_razonables(t):
    """margin, padding y gap: hasta 64px o 4rem. box-shadow: hasta 32px o 2rem."""
    topes = {"px": 64, "rem": 4, "em": 4}
    for s, p, v in t["css"]:
        if p.startswith(("margin", "padding")) or p == "gap":
            if any(n and n > topes.get(u, 0) for n, u in medidas(v)):
                yield f"«{s} {{ {p}: {v} }}»: como mucho 64px o 4rem"
        if p == "box-shadow" and any(n and n > {"px": 32, "rem": 2, "em": 2}.get(u, 0) for n, u in medidas(v)):
            yield f"«{s} {{ {p}: {v} }}»: la sombra es demasiado grande (máximo 32px)"


def documentado(t):
    """DESIGN.md tiene description y, en este orden: Overview, Colors, Typography, Layout, Elevation & Depth, Shapes, Components, Do's and Don'ts."""
    if not str(t["datos"].get("description", "")).strip():
        yield "falta «description» en los datos de DESIGN.md"
    titulos = [x.strip() for x in re.findall(r"^## (.+)$", t["texto"], re.M)]
    faltan = [a for a in APARTADOS if a not in titulos]
    if faltan:
        yield f"faltan apartados en DESIGN.md: {', '.join(faltan)}"
    elif [x for x in titulos if x in APARTADOS] != APARTADOS:
        yield f"los apartados van en este orden: {', '.join(APARTADOS)}"


def identidad_propia(t):
    """El tema trae logo y favicon en SVG o PNG."""
    for nombre in ("logo", "favicon"):
        if not any((t["carpeta"] / f"{nombre}.{e}").is_file() for e in ("svg", "png")):
            yield f"no tiene {nombre}: se usará el del gimnasio"


def lectura_comoda(t):
    """No hay text-align: justify, ni mayúsculas fuera de título, botón, etiqueta o cabecera."""
    for s, p, v in t["css"]:
        if p == "text-align" and v == "justify":
            yield f"«{s}»: el texto justificado deja huecos que cuestan de leer"
        if p == "text-transform" and v == "uppercase" and not re.search(r"\.(titulo|boton|etiqueta|app-)", s):
            yield f"«{s}»: mucho texto en mayúsculas cuesta de leer"


# (identificador, revisor, criterio, título, función, ¿bloquea?)
NORMAS = [
    ("WCAG-01", "WCAG", "1.4.3", "El texto se lee en claro y en oscuro", texto_se_lee, True),
    ("WCAG-02", "WCAG", "1.4.11", "Los campos de formulario se distinguen", campos_con_borde, True),
    ("WCAG-03", "WCAG", "1.4.1", "Los enlaces no dependen solo del color", enlaces_subrayados, True),
    ("WCAG-04", "WCAG", "2.4.3", "El orden visual coincide con el del teclado", orden_igual, True),
    ("WCAG-05", "WCAG", "1.4.12", "El espacio entre letras permite leer", letras_separadas, True),
    ("WCAG-06", "WCAG", "1.4.11", "El dibujo del cuerpo destaca los músculos", musculos_visibles, False),
    ("UX-01", "UI-UX", "Tipografía", "Letra legible y con recambio", letra_legible, True),
    ("UX-02", "UI-UX", "Modos", "Claro es claro y oscuro es oscuro", modos_distintos, True),
    ("UX-03", "UI-UX", "Espacio", "Huecos y sombras razonables", huecos_razonables, True),
    ("UX-04", "UI-UX", "Sistema", "DESIGN.md completo y en orden", documentado, True),
    ("UX-05", "UI-UX", "Identidad", "Logo y favicon propios", identidad_propia, False),
    ("UX-06", "UI-UX", "Lectura", "El texto se lee con comodidad", lectura_comoda, False),
]


def revisar(datos: dict, texto: str, css: str, carpeta) -> list[dict]:
    tema = {"datos": datos, "texto": texto, "css": list(declaraciones(css)), "carpeta": carpeta}
    informe = []
    for ident, revisor, criterio, titulo, funcion, bloquea in NORMAS:
        problemas = list(funcion(tema))
        informe.append({"id": ident, "revisor": revisor, "criterio": criterio, "titulo": titulo,
                        "estado": "pasa" if not problemas else "falla" if bloquea else "aviso", "problemas": problemas})
    return informe


if __name__ == "__main__":
    print("# Normas que revisan un tema\n")
    print("Este fichero se genera solo: `docker compose exec -T api python revisores.py > NORMAS.md`\n")
    print("Antes que estas se comprueba el **FORMATO**: los ficheros cumplen [CONTRATO.md](CONTRATO.md).\n")
    print("| Norma | Criterio | Condición exacta | ¿Bloquea? |\n|---|---|---|---|")
    for ident, revisor, criterio, titulo, funcion, bloquea in NORMAS:
        print(f"| {ident} | {criterio} | {funcion.__doc__} | {'Sí' if bloquea else 'Avisa'} |")
