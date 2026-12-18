# Tarea: revisa, mejora y amplía las normas

Las [normas](NORMAS.md) deciden si un tema vale. No son perfectas: ahora son tuyas.

Aquí sí se programa, en Python y solo en dos ficheros: `backend/revisores.py` y `backend/probar_normas.py`.

## Antes de tocar nada

```bash
docker compose exec api python probar_normas.py
```

Deben salir todas con ✓.

## 1. Revisa

Elige dos normas. Intenta colar en un tema algo malo que no detecten.
Anota qué has probado y qué ha pasado.

## 2. Mejora

Arregla una norma para que detecte lo que se colaba. Añade ese ejemplo a tu prueba.

## 3. Amplía

Añade una norma tuya. Son tres cosas:

1. En `revisores.py`, una función que dé los problemas. Su texto es la condición exacta.

```python
def oscuro_sin_negro_puro(t):
    """El fondo del modo oscuro no es negro puro."""
    if t["datos"]["colors"]["dark"]["background"].lower() in ("#000", "#000000"):
        yield "usa un gris muy oscuro en lugar de negro puro"
```

2. Una línea en la lista `NORMAS`:

```python
    ("UX-07", "UI-UX", "Modos", "El oscuro no es negro puro", oscuro_sin_negro_puro, False),
```

3. En `probar_normas.py`, un caso que la haga saltar:

```python
    "UX-07": ("DESIGN.md", 'background: "#09090b"', 'background: "#000000"'),
```

No copies un ejemplo: piensa la tuya. Algunas ideas:

- El botón principal se distingue del fondo (contraste 3:1).
- `muscle-main` y `muscle-secondary` se distinguen entre sí.
- El tema no se llama igual que uno de serie.
- `theme.css` no pone mayúsculas en las tarjetas.

Hay tres ejemplos resueltos en [el manual de normas](manuales/02-manual-reglas.pdf).

## 4. Actualiza la lista

```bash
docker compose exec -T api python revisores.py > NORMAS.md
docker compose exec api python probar_normas.py
```

## Hecho cuando

- [ ] Mi norma es determinista: con los mismos ficheros da el mismo resultado.
- [ ] Tiene número, criterio y condición exacta.
- [ ] Sé decir por qué bloquea o por qué solo avisa.
- [ ] `probar_normas.py` sale entero con ✓.
- [ ] Mi tema sigue pasando, o sé por qué ya no.
- [ ] `NORMAS.md` está al día.

No rebajes una norma solo para que pase tu tema.
