# Paso 2. Validar

**Primero, las normas.** El taller las pasa al guardar. Debajo de cada una sale el motivo. Todas están en [NORMAS.md](NORMAS.md).

| Sale | Qué haces |
|---|---|
| ✗ Falla | Corregir. Con un fallo no se puede publicar |
| ! Aviso | Leerlo y decidir |
| ✓ Pasa | Nada |

Pasar las normas **no** significa cumplir WCAG: miden solo una parte. Por eso después pruebas a mano.

También desde la terminal. Cambia `mi-tema` por el nombre de tu borrador.
Dentro de Docker, tu carpeta `temas/` se llama `mis-temas/`:

```bash
docker compose exec api python temas.py comprobar mis-temas/mi-tema
```

**Después, a mano.** En el escaparate pulsa **Abrir en otra pestaña**:

| Prueba | Va bien si… | Si no |
|---|---|---|
| Recorre la página con `Tab` | Siempre ves dónde estás | Separa más los colores de texto y fondo |
| Zoom al 200 % | Nada se corta ni se monta | Reduce huecos y tamaños en `theme.css` |
| En el taller, pulsa **Móvil** | No hay que moverse de lado | Reduce huecos y tamaños |
| Mira claro y oscuro | Los dos se leen sin esfuerzo | Cambia los colores de ese modo |
| Busca el botón principal | Se ve a la primera | Haz `primary` más distinto del fondo |
| Imagina que no ves colores | Avisos y músculos se entienden por el texto | En `theme.css`, quita bordes o sombras que parezcan avisos |

Al publicar marcarás seis casillas sobre estas pruebas.

- [ ] Ninguna norma falla.
- [ ] He hecho las pruebas de la tabla.

---

[Índice](README.md) · Siguiente: [Desplegar y empaquetar](03-desplegar.md)
