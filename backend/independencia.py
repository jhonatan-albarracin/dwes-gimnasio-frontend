"""Demuestra que cambiar de tema no cambia lo que hace la web.

    docker compose exec api python independencia.py

Pide las mismas pantallas con cada tema instalado y compara el HTML,
quitando solo lo que es aspecto: el <style>, el logo y el favicon.
"""
import http.cookiejar
import re
import urllib.parse
import urllib.request

import temas

WEBS = {"socios": ("http://web-socios:8080", "ana", ["/", "/rutinas", "/rutinas/nueva", "/mi-cuenta"]),
        "admin": ("http://web-admin:8080", "admin", ["/socios", "/ejercicios", "/ejercicios/nuevo"])}


def entrar(base, usuario):
    navegador = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    pagina = navegador.open(base + "/login").read().decode()
    csrf = re.search(r'name="csrf" value="(\w+)"', pagina).group(1)
    datos = urllib.parse.urlencode({"csrf": csrf, "usuario": usuario, "password": "gimnasio"}).encode()
    if 'name="password"' in navegador.open(base + "/login", datos).read().decode():
        raise SystemExit(f"No puedo entrar como {usuario}: ¿has cambiado su contraseña? (python db.py lo deja como al principio)")
    return navegador


def sin_aspecto(html):
    html = re.sub(r"<style>.*?</style>", "", html, flags=re.S)
    return re.sub(r'(http://localhost:8000/temas/[^"]+|/img/(logo|favicon)\.svg)', "IMAGEN", html)


antes = temas.activos()
fallos = 0
try:
    for app, (base, usuario, rutas) in WEBS.items():
        navegador = entrar(base, usuario)
        originales = {}
        for tema in temas.listar():
            temas.activar(app, tema["slug"])
            distintas = []
            for ruta in rutas:
                pagina = sin_aspecto(navegador.open(base + ruta).read().decode())
                if originales.setdefault(ruta, pagina) != pagina:
                    distintas.append(ruta)
            fallos += len(distintas)
            print(f"{'✗' if distintas else '✓'} web de {app} con «{tema['nombre']}»: "
                  + (f"cambian {', '.join(distintas)}" if distintas else f"{len(rutas)} pantallas, el mismo HTML"))
finally:
    for app, slug in antes.items():
        temas.activar(app, slug)
print("Cambiar de tema no cambia lo que hace la web." if not fallos else "Hay diferencias que no son de aspecto.")
raise SystemExit(1 if fallos else 0)
