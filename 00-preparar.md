# Paso 0. Preparar el equipo

**Docker** es un programa que arranca las webs en tu equipo sin instalar PHP ni Python.

1. Descarga [gimnasioFrontend.zip](gimnasioFrontend.zip) y descomprímelo.
2. Arranca Docker. Si no lo tienes, [instálalo](https://docs.docker.com/get-started/get-docker/). En Windows es Docker Desktop: si pide activar WSL 2, acepta.
3. Abre la carpeta en VS Code y después **Terminal** → **Nuevo terminal**. Escribe `docker compose version`. Debe salir un número.
4. Escribe `docker compose up -d --build`. La primera vez tarda, porque descarga cosas.
5. Entra en <http://localhost:8080> con `ana` / `gimnasio`. Crea una rutina.
6. Entra en <http://localhost:8081> con `admin` / `gimnasio`.

| Si falla | Qué hacer |
|---|---|
| `command not found` o «no se reconoce como nombre de un cmdlet» | Docker no está instalado |
| `Cannot connect to the Docker daemon` | Docker está apagado: ábrelo |
| `port is already allocated` | Otro ejercicio usa ese puerto: en su carpeta, `docker compose down` |

- [ ] Las dos webs funcionan.
- [ ] Sé explicar UI, UX y WCAG con un ejemplo de cada una ([introducción](manuales/03-introduccion-ui-ux-wcag.pdf)).

---

[Índice](README.md) · Siguiente: [Diseñar tu tema](01-disenar.md)
