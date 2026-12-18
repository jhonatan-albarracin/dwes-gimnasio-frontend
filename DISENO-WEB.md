# Cómo diseñar una web: UI, UX y WCAG

## Tres ideas

| Sigla | Pregunta que responde |
|---|---|
| **UI** (interfaz) | ¿Cómo se ve? Colores, letra, formas |
| **UX** (experiencia) | ¿Cuesta poco hacer lo que vengo a hacer? |
| **WCAG** (accesibilidad) | ¿Puede usarlo cualquiera, vea, oiga o se mueva como sea? |

Las [WCAG 2.2](https://www.w3.org/TR/WCAG22/) son la norma de accesibilidad de la web. Tienen niveles A, AA y AAA. Lo habitual es cumplir **AA**.

## WCAG: cuatro principios

| Principio | Significa | Ejemplo en el gimnasio |
|---|---|---|
| Perceptible | Se puede ver u oír | El texto contrasta con el fondo |
| Operable | Se puede manejar | Todo se usa con el teclado |
| Comprensible | Se entiende | El error dice qué falta |
| Robusto | Funciona con ayudas técnicas | Cada campo tiene su etiqueta |

## Las medidas que hay que saber

| Qué | Mínimo | Criterio |
|---|---|---|
| Contraste del texto | 4.5:1 (letra grande, 3:1) | 1.4.3 |
| Contraste de bordes de campos y dibujos necesarios | 3:1 | 1.4.11 |
| Zona para pulsar | 24 × 24 px | 2.5.8 |
| Zoom | 200 % sin perder nada | 1.4.4 |
| Pantalla estrecha | 320 px sin desplazarse de lado | 1.4.10 |
| Foco del teclado | Siempre visible | 2.4.7 |
| Color | Nunca es la única pista | 1.4.1 |

## Pistas de UI-UX

| Concepto | Pista |
|---|---|
| Jerarquía | Lo más importante, más grande o con más color. Un botón principal por pantalla |
| Consistencia | Lo mismo se ve igual en todas las pantallas |
| Espacio | Deja aire. Lo que va junto, cerca |
| Color | Uno de acción, unos neutros, y rojo y verde solo para avisos |
| Letra | Una o dos. Texto normal de 16 px; nunca menos de 12 px |
| Respuesta | Cada acción se nota: aviso de guardado o de error |
| Móvil | Diseña primero para la pantalla pequeña |

## Procedimiento

```mermaid
flowchart LR
    A["1. Para quién"] --> B["2. DESIGN.md"]
    B --> C["3. Colores, letra,<br/>formas"]
    C --> D["4. Escaparate"]
    D --> E["5. Normas"]
    E -->|falla| C
    E -->|pasa| F["6. Revisión a mano"]
    F --> G["7. Publicar"]
```

**Cómo leerlo:** se avanza de izquierda a derecha. Si una norma falla, se vuelve a diseñar.

1. **Para quién:** escribe quién lo usa, dónde y para qué.
2. **DESIGN.md:** escribe el estilo y el porqué.
3. **Diseña:** primero colores y letra; después las formas.
4. **Escaparate:** mira todas las piezas, en claro, oscuro y móvil.
5. **Normas:** corrige los fallos. Lee los avisos.
6. **A mano:** usa el teclado, el zoom y tus ojos.
7. **Publica** y prueba la web de verdad.

## Qué revisa el taller

El taller aplica una lista de normas, una a una: [NORMAS.md](NORMAS.md).
Son **deterministas**: con los mismos ficheros dan siempre el mismo resultado.

**Pasarlas no significa cumplir WCAG.** Miden solo lo que un tema puede cambiar y un programa puede medir.
Lo demás lo miras tú, antes de publicar: teclado, zoom, móvil y colores.

¿Echas en falta una norma? Es tu tarea: [TAREA-NORMAS.md](TAREA-NORMAS.md).
