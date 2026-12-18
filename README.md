# Ejercicio: diseña un tema para el gimnasio

**Es opcional y no se entrega:** lo haces y ya está. Actualizado el 18 de diciembre de 2026.

El gimnasio **SacaPecho & GanaCulo** quiere cambiar de imagen sin tocar el programa.
Tú diseñas un **tema**: colores, letra, formas y logo.

## 1. Qué te damos y qué te pedimos

**Te damos:**

| Qué | Para qué |
|---|---|
| Web de socios, web de gestión y API (guarda los datos) | Ya funcionan |
| Taller de diseño (dentro de la web de gestión) | Crear, probar, validar y publicar tu tema |
| Temas de ejemplo: «Básico» y «Neón nocturno» | Partir de algo |
| [Manual de las webs](manuales/01-manual-webapps.pdf) | Saber usar cada pantalla |
| [Manual de normas](manuales/02-manual-reglas.pdf) | Añadir normas, si quieres más |
| [Introducción a UI, UX y WCAG](manuales/03-introduccion-ui-ux-wcag.pdf) | UI: cómo se ve. UX: si cuesta usarlo. WCAG: si lo puede usar cualquiera |

**Te pedimos:** un tema propio, con la personalidad que elijas, que pase las normas.

**No hace falta** tocar PHP ni la API.

Al terminar tendrás tu tema funcionando y sabrás responder:

- ¿Para quién es tu gimnasio?
- ¿Qué norma falla si pones `text` del mismo color que `background`? (Pruébalo y deshazlo.)
- ¿Por qué tu tema no rompe la app?

```mermaid
flowchart LR
    A["Preparar"] --> B["Diseñar"]
    B --> C["Validar"]
    C -->|falla| B
    C -->|pasa| D["Desplegar"]
    D --> E["Empaquetar"]
```

**Cómo leerlo:** de izquierda a derecha; si la validación falla, vuelves a diseñar.

Puedes parar al final de cada apartado: todo se guarda en `temas/`.

## El paso a paso

| Paso | Qué haces |
|---|---|
| 0 | [Preparar el equipo](00-preparar.md) |
| 1 | [Diseñar tu tema](01-disenar.md) |
| 2 | [Validar](02-validar.md) |
| 3 | [Desplegar y empaquetar](03-desplegar.md) |
| 4 | [Si quieres más: amplía las normas](04-ampliar-normas.md) |
| 5 | [Si te atascas](05-cuando-algo-falla.md) |

Para empezar, descarga [gimnasioFrontend.zip](gimnasioFrontend.zip) y ve al [paso 0](00-preparar.md).
