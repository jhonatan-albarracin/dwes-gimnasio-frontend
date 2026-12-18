"""Comprueba que cada norma detecta lo que dice.

    docker compose exec api python probar_normas.py

Parte del tema básico, lo estropea a propósito y mira si salta la norma.
Cada norma necesita su caso en CASOS.
"""
import shutil
import tempfile
from pathlib import Path

import revisores
import temas

# norma: (fichero, texto que se busca, texto que lo sustituye)
# Sin texto que buscar, se añade al final. Sin fichero nuevo (None), se borra el fichero.
CASOS = {
    "FORMATO": ("theme.css", "", ".boton { display: none }"),
    "WCAG-01": ("DESIGN.md", 'text: "#18181b"', 'text: "#eeeeee"'),
    "WCAG-02": ("theme.css", "", ".campo { border: none }"),
    "WCAG-03": ("theme.css", "", ".enlace { text-decoration: none }"),
    "WCAG-04": ("theme.css", "", ".titulo { order: 2 }"),
    "WCAG-05": ("theme.css", "", ".titulo { letter-spacing: 1em }"),
    "WCAG-06": ("DESIGN.md", 'muscle-main: "#dc2626"', 'muscle-main: "#d4d4d8"'),
    "UX-01": ("theme.css", "", ".titulo { font-family: cursive }"),
    "UX-02": ("DESIGN.md", 'background: "#f4f4f5"', 'background: "#000000"'),
    "UX-03": ("theme.css", "", ".tarjeta { padding: 200px }"),
    "UX-04": ("DESIGN.md", "## Layout", "## Otra cosa"),
    "UX-05": ("logo.svg", "", None),
    "UX-06": ("theme.css", "", ".tarjeta { text-align: justify }"),
}


def estropear(carpeta: Path, fichero: str, busca: str, pone: str | None):
    ruta = carpeta / fichero
    if pone is None:
        ruta.unlink()
        return
    texto = ruta.read_text(encoding="utf-8") if ruta.exists() else ""
    if busca not in texto:
        raise SystemExit(f"El caso no vale: «{busca}» no está en {fichero}")
    ruta.write_text(texto.replace(busca, pone, 1) if busca else f"{texto}\n{pone}\n", encoding="utf-8")


fallos = []
basico = temas.TEMAS / "basico"
if temas.comprobar(basico):
    fallos.append("el tema básico ya no pasa: " + "; ".join(temas.comprobar(basico)))
for ident in ["FORMATO"] + [n[0] for n in revisores.NORMAS]:
    if ident not in CASOS:
        fallos.append(f"{ident}: no tiene caso de prueba")
        print(f"✗ {ident}")
        continue
    with tempfile.TemporaryDirectory() as tmp:
        copia = Path(tmp) / "caso"
        shutil.copytree(basico, copia)
        estropear(copia, *CASOS[ident])
        salta = any(r["id"] == ident and r["estado"] != "pasa" for r in temas.informe(copia))
    print(f"{'✓' if salta else '✗'} {ident}")
    if not salta:
        fallos.append(f"{ident}: no detecta su caso")

# Endurecer una norma puede dejar fuera temas que ya estaban publicados: la web vuelve al básico
for d in sorted(temas.TEMAS.iterdir()):
    if d.is_dir() and temas.SLUG.match(d.name) and temas.comprobar(d):
        print(f"! El tema publicado «{d.name}» ya no pasa: corrígelo en el taller y vuelve a publicarlo.")

print("\n".join(fallos) or "✓ Todas las normas detectan lo que dicen.")
raise SystemExit(1 if fallos else 0)
