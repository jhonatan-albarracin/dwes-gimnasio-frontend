# Introducción a UI, UX y WCAG

## Tres palabras

| | Qué es | Pregunta |
|---|---|---|
| **UI**: interfaz de usuario | Lo que se ve y se toca | ¿Cómo se ve? |
| **UX**: experiencia de usuario | Cómo te va al usarlo | ¿Consigo lo que quiero sin pelearme? |
| **WCAG**: pautas de accesibilidad | La norma para que todo el mundo pueda usarlo | ¿Puede cualquiera? |

Una web puede ser bonita (UI) y difícil de usar (UX). O fácil para ti e imposible para otra persona (WCAG).

## Por qué importan

**Las personas.** Hay quien no ve bien, no distingue colores, no usa ratón o no oye.
Y todo el mundo alguna vez mira el móvil al sol, con una mano o con prisa.

**La realidad.** En 2026, el 95,9 % de un millón de páginas de inicio tenía fallos de accesibilidad detectables. Los más frecuentes:

| Fallo | Páginas |
|---|---|
| Texto con poco contraste | 83,9 % |
| Imágenes sin texto alternativo | 53,1 % |
| Campos de formulario sin etiqueta | 51 % |
| Enlaces vacíos | 46,3 % |

Fuente: [WebAIM Million, 2026](https://webaim.org/projects/million/).

**La ley.** En España, el [Real Decreto 1112/2018](https://www.boe.es/buscar/act.php?id=BOE-A-2018-12699) obliga a las webs y apps del sector público.
La [Ley 11/2023](https://www.boe.es/buscar/act.php?id=BOE-A-2023-11022) la amplía a ciertos productos y servicios privados, con aplicación desde el 28 de junio de 2025.
A quién obliga cada una depende del caso: míralo en el texto.

**El oficio.** Saber esto te distingue como desarrolladora o desarrollador.

## WCAG en cuatro principios

La versión actual es [WCAG 2.2](https://www.w3.org/TR/WCAG22/), recomendación del W3C de diciembre de 2024.

```mermaid
flowchart LR
    A["Perceptible<br/>se ve o se oye"] --- B["Operable<br/>se puede manejar"]
    B --- C["Comprensible<br/>se entiende"]
    C --- D["Robusto<br/>funciona con ayudas"]
```

**Cómo leerlo:** son las cuatro cosas que una web tiene que cumplir a la vez.

Cada criterio tiene un nivel: **A**, **AA** o **AAA**. Lo habitual es cumplir **AA**.

## Ejemplos: mal y bien

Los colores y formas de estos ejemplos se ven en el PDF.

<div class="par">
<div class="mal"><b class="t">✗ Poco contraste</b><span style="color:#b4b4b8">Tu cuota vence mañana.</span></div>
<div class="bien"><b class="t">✓ Se lee</b><span style="color:#18181b">Tu cuota vence mañana.</span></div>
</div>

Criterio 1.4.3: texto normal, 4.5:1 como mínimo.

<div class="par">
<div class="mal"><b class="t">✗ Solo el color informa</b><span style="color:#b91c1c">●</span> Sala 1 &nbsp; <span style="color:#3f6212">●</span> Sala 2</div>
<div class="bien"><b class="t">✓ Color y texto</b><span style="color:#b91c1c">✗</span> Sala 1: llena &nbsp; <span style="color:#3f6212">✓</span> Sala 2: libre</div>
</div>

Criterio 1.4.1: el color no puede ser la única pista.

<div class="par">
<div class="mal"><b class="t">✗ Sin etiqueta</b><div style="border:1px solid #71717a;border-radius:6px;padding:6px;color:#a1a1aa">Nombre</div>Al escribir, la pista desaparece.</div>
<div class="bien"><b class="t">✓ Con etiqueta</b>Nombre<div style="border:1px solid #52525b;border-radius:6px;padding:6px">Lunes de pierna</div>Siempre sabes qué es.</div>
</div>

Criterios 1.3.1 y 3.3.2: cada campo dice qué pide.

<div class="par">
<div class="mal"><b class="t">✗ Diminuto y pegado</b><span style="font-size:8pt;border:1px solid #71717a;padding:0 2px">Editar</span><span style="font-size:8pt;border:1px solid #71717a;padding:0 2px">Borrar</span></div>
<div class="bien"><b class="t">✓ Grande y separado</b><span style="border:1px solid #18181b;border-radius:6px;padding:6px 14px">Editar</span> &nbsp; <span style="border:1px solid #b91c1c;color:#b91c1c;border-radius:6px;padding:6px 14px">Borrar</span></div>
</div>

Criterio 2.5.8: para pulsar, 24 × 24 px como mínimo (o separación suficiente).

<div class="par">
<div class="mal"><b class="t">✗ Error que no ayuda</b>Error 422.</div>
<div class="bien"><b class="t">✓ Error que ayuda</b>Falta el nombre de la rutina. Escríbelo y vuelve a guardar.</div>
</div>

Criterios 3.3.1 y 3.3.3: di qué pasa y cómo arreglarlo.

<div class="par">
<div class="mal"><b class="t">✗ Todo grita igual</b><span style="background:#a3e635;padding:5px 9px">Guardar</span> <span style="background:#a3e635;padding:5px 9px">Cancelar</span> <span style="background:#a3e635;padding:5px 9px">Borrar</span></div>
<div class="bien"><b class="t">✓ Una acción principal</b><span style="background:#a3e635;padding:5px 9px;font-weight:bold">Guardar</span> &nbsp; <u>Cancelar</u></div>
</div>

Es una pista de UI, no un criterio WCAG: se llama **jerarquía**.

Otros fallos que no se ven en un dibujo:

| Mal uso | Qué pasa | Criterio |
|---|---|---|
| Quitar el borde del foco | Con teclado no sabes dónde estás | 2.4.7 |
| Imagen importante sin `alt` | Un lector de pantalla no la cuenta | 1.1.1 |
| Ancho fijo | En el móvil hay que moverse de lado | 1.4.10 |
| Cambiar el orden solo con CSS | El teclado salta de forma rara | 2.4.3 |

## UX: diez reglas clásicas

Jakob Nielsen resumió [diez heurísticas de usabilidad](https://www.nngroup.com/articles/ten-usability-heuristics/) (en inglés). Cinco para empezar:

| Heurística | En el gimnasio |
|---|---|
| Se ve qué está pasando | «Rutina guardada» |
| Habla como la gente | «Dar de baja», no «DELETE user» |
| Puedes deshacer o salir | Volver sin perder lo escrito |
| Todo igual en todas partes | El botón principal siempre se ve igual |
| Evita el error antes de que ocurra | Pedir confirmación antes de borrar |

No todas las cumple todavía el gimnasio. Busca cuál falla.

## Cómo comprobarlo

1. Usa la web solo con el teclado: `Tab`, `Intro` y espacio.
2. Haz zoom al 200 % y estrecha la ventana a 320 px.
3. Mide el contraste con [WebAIM](https://webaim.org/resources/contrastchecker/).
4. Pide a otra persona que haga una tarea y mira dónde duda, sin ayudarla.
5. En el taller, lee las normas. Pasarlas **no** certifica que se cumpla WCAG.

## Para seguir

Enlaces y cifras consultados el 18 de diciembre de 2026.

| Recurso | Idioma |
|---|---|
| [Introducción a la accesibilidad (W3C WAI)](https://www.w3.org/WAI/fundamentals/accessibility-intro/es) | Español |
| [Accesibilidad en MDN](https://developer.mozilla.org/es/docs/Web/Accessibility) | Español |
| [WCAG 2.2, referencia rápida](https://www.w3.org/WAI/WCAG22/quickref/) | Inglés |
| [WCAG 2.2, texto completo](https://www.w3.org/TR/WCAG22/) | Inglés |
