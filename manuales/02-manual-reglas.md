# Manual para añadir normas de UI, UX y WCAG

Una **norma** es una condición que un tema cumple o no cumple. La decide un programa, no una opinión.

## Cómo funciona

```mermaid
flowchart LR
    T["Ficheros del tema"] --> F["Formato:<br/>se pueden leer y<br/>cumplen el contrato"]
    F -->|bien| N["Normas, una a una"]
    F -->|mal| X["Falla"]
    N --> I["Informe:<br/>pasa, falla o aviso"]
```

**Cómo leerlo:** primero se mira el formato. Solo si está bien se pasan las normas.

Todo está en `backend/revisores.py`. La lista completa, con sus condiciones, está en `NORMAS.md`.

## Qué es determinista

Con los mismos ficheros, siempre el mismo resultado.

| Sí es una norma | No es una norma |
|---|---|
| «El contraste es 4.5:1 o más» | «Los colores combinan bien» |
| «Las esquinas no pasan de 24px» | «Las esquinas son bonitas» |
| «La descripción tiene 30 letras o más» | «La descripción se entiende» |

Lo de la derecha lo miras tú, a mano.

## Las tres piezas de una norma

1. **Una función** que recibe el tema y da los problemas. Su texto es la condición exacta.
2. **Una línea** en la lista `NORMAS`: número, revisor, criterio, título, función y si bloquea.
3. **Un caso de prueba** en `backend/probar_normas.py` que la haga saltar.

La función recibe `t`, con esto dentro:

| Dato | Qué es | Ejemplo |
|---|---|---|
| `t["datos"]` | Los datos de `DESIGN.md` | `t["datos"]["colors"]["light"]["primary"]` |
| `t["texto"]` | Todo el `DESIGN.md` | Para buscar apartados |
| `t["css"]` | Cada línea de `theme.css` | `(".titulo", "font-size", "20px")` |
| `t["carpeta"]` | La carpeta del tema | Para mirar si hay logo |

Ayudas que ya existen: `contraste(a, b)`, `luminancia(color)` y `medidas(valor)`.

## ¿Bloquea o avisa?

**Bloquea** (`True`) si alguien no podría usar la web. **Avisa** (`False`) si es mejorable.

## Ejemplo 1: una norma WCAG

Criterio 1.4.4: la letra tiene que poder crecer. Con `rem` sigue el tamaño que cada persona pone en su navegador.

```python
def letra_ampliable(t):
    """theme.css pone el tamaño de letra en rem o em, no en px."""
    for selector, propiedad, valor in t["css"]:
        if propiedad == "font-size" and valor.endswith("px"):
            yield f"«{selector}»: usa rem en lugar de {valor}"
```

```python
    ("WCAG-07", "WCAG", "1.4.4", "La letra sigue el tamaño del navegador", letra_ampliable, False),
```

```python
    "WCAG-07": ("theme.css", "", ".titulo { font-size: 20px }"),
```

## Ejemplo 2: una norma de UI

Coherencia visual: las esquinas no se exageran.

```python
def esquinas_contenidas(t):
    """Ninguna esquina (sm, md, lg) pasa de 24px."""
    for nombre in ("sm", "md", "lg"):
        valor = t["datos"]["rounded"][nombre]
        if valor.endswith("px") and float(valor[:-2]) > 24:
            yield f"rounded.{nombre} es {valor}: como mucho 24px"
```

```python
    ("UX-08", "UI-UX", "Formas", "Las esquinas no se exageran", esquinas_contenidas, False),
```

```python
    "UX-08": ("DESIGN.md", "lg: 16px", "lg: 40px"),
```

## Ejemplo 3: una norma de UX

Quien elige un tema necesita saber para qué es.

```python
def descripcion_util(t):
    """La description de DESIGN.md tiene 30 letras o más."""
    if len(str(t["datos"].get("description", "")).strip()) < 30:
        yield "cuenta en description para quién es el tema"
```

```python
    ("UX-09", "UI-UX", "Sistema", "La descripción dice para quién es", descripcion_util, False),
```

```python
    "UX-09": ("DESIGN.md", 'description: "El diseño de partida: limpio, con verde lima."', 'description: "Verde"'),
```

## Paso a paso

1. Pasa la prueba antes de tocar nada: `docker compose exec api python probar_normas.py`
2. Escribe la función en `revisores.py`, **encima** de la lista `NORMAS`.
3. Añade su línea al final de la lista.
4. Añade su caso en `CASOS`, en `probar_normas.py`.
5. Vuelve a pasar la prueba. Todo con ✓.
6. Actualiza la lista: `docker compose exec -T api python revisores.py > NORMAS.md`
7. Abre tu tema en el taller y mira la línea nueva.

## Mejorar una norma que ya existe

Intenta colar algo malo que no detecte. Si se cuela, añade ese ejemplo a la prueba y arregla la función.
No la rebajes para que pase tu tema.

## Las normas de formato

`theme.css` solo admite ciertas piezas y propiedades. Están en `backend/temas.py`: `PIEZAS` y `PROPIEDADES`.
Ampliarlas es delicado: una propiedad como `display` permitiría esconder botones.

## Errores frecuentes

| Qué pasa | Por qué |
|---|---|
| `no tiene caso de prueba` | Falta la línea en `CASOS` |
| `El caso no vale` | El texto que buscas no está en el tema básico |
| `no detecta su caso` | La función no da ningún problema con ese cambio |
| La web vuelve al diseño básico | Tu norma bloquea un tema ya publicado |
