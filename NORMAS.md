# Normas que revisan un tema

Este fichero se genera solo: `docker compose exec -T api python revisores.py > NORMAS.md`

Antes que estas se comprueba el **FORMATO**: los ficheros cumplen [CONTRATO.md](CONTRATO.md).

| Norma | Criterio | Condición exacta | ¿Bloquea? |
|---|---|---|---|
| WCAG-01 | 1.4.3 | 4.5:1 o más, en claro y oscuro: text, muted, danger y success sobre background y surface; on-primary sobre primary; on-header sobre header; #ffffff sobre media. | Sí |
| WCAG-02 | 1.4.11 | theme.css no cambia ninguna propiedad border de .campo, salvo el radio. | Sí |
| WCAG-03 | 1.4.1 | Si theme.css cambia text-decoration de .enlace, el valor incluye underline. | Sí |
| WCAG-04 | 2.4.3 | theme.css no usa order ni valores terminados en -reverse. | Sí |
| WCAG-05 | 1.4.12 | letter-spacing es como mucho 0.3em, 0.3rem o 5px. | Sí |
| WCAG-06 | 1.4.11 | muscle-main y muscle-secondary tienen 3:1 o más sobre muscle-rest. | Avisa |
| UX-01 | Tipografía | Cada font-family termina en una letra genérica y no usa cursive ni fantasy. | Sí |
| UX-02 | Modos | Luminancia del fondo: 0.5 o más en claro y 0.2 o menos en oscuro. | Sí |
| UX-03 | Espacio | margin, padding y gap: hasta 64px o 4rem. box-shadow: hasta 32px o 2rem. | Sí |
| UX-04 | Sistema | DESIGN.md tiene description y, en este orden: Overview, Colors, Typography, Layout, Elevation & Depth, Shapes, Components, Do's and Don'ts. | Sí |
| UX-05 | Identidad | El tema trae logo y favicon en SVG o PNG. | Avisa |
| UX-06 | Lectura | No hay text-align: justify, ni mayúsculas fuera de título, botón, etiqueta o cabecera. | Avisa |
