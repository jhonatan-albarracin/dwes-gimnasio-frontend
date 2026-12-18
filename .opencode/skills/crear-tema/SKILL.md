---
name: crear-tema
description: "Crea o cambia un tema de las webs del gimnasio: colores claro y oscuro, letra, esquinas, logo, favicon y theme.css. Úsala cuando digan «tema», «colores», «logo», «diseño» o «cambia el aspecto»."
---

# crear-tema

**Versión:** 0.4.0 · **Estado:** probado (0.1.x), esta versión sin probar

## Procedimiento

1. Leer `DISENO-WEB.md`, `CONTRATO.md` y `backend/temas/basico/DESIGN.md`.
2. Preguntar, de una en una: para quién es, qué sensación debe dar y qué color manda.
3. Crear `temas/<nombre>/DESIGN.md` con los 15 colores en `light` y en `dark`, la letra y las esquinas. Entre comillas los textos con `:`.
4. Explicar debajo las decisiones, con los apartados de `SISTEMA-DE-DISENO.md` y en ese orden. `theme.css`, logo y favicon deben cumplir lo escrito.
5. Crear `logo.svg` y `favicon.svg` sencillos y originales. No copiar marcas.
6. Crear `theme.css` solo si hace falta, solo con las piezas y propiedades del contrato de `CONTRATO.md`. Los colores van en `DESIGN.md`.
7. Comprobar: `docker compose exec api python temas.py comprobar mis-temas/<nombre>`. Corregir hasta que salga bien. Ojo: dentro del contenedor la carpeta `temas/` se llama `mis-temas/`; escribe `mis-temas/` en el comando, también cuando se lo des a la persona.
8. Decir cómo seguir: web de gestión → **Taller** → abrir el borrador, mirar el escaparate, revisar y publicar.

## No hacer

- No escribir fuera de `temas/`.
- No usar letras ni imágenes de otros servidores.
