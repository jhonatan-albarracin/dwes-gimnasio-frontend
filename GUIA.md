# Cómo se separa el diseño del programa

El enunciado está en [README.md](README.md).

Aquí todo funciona ya. Tu trabajo es solo diseñar.
Antes, lee [SISTEMA-DE-DISENO.md](SISTEMA-DE-DISENO.md): qué es `DESIGN.md`, los agentes de IA y Tailwind. En 8 pasos verás por qué puedes hacerlo sin romper nada.

## La idea

```mermaid
flowchart TB
    subgraph P["Programar (ya está hecho)"]
        API["API y base de datos"] --> PHP["Vistas PHP:<br/>qué hay en cada pantalla"]
    end
    PHP -->|"ponen nombres: tarjeta, boton"| C["El contrato:<br/>lista de nombres"]
    subgraph D["Diseñar (tu parte)"]
        T["Tema: DESIGN.md, theme.css,<br/>logo y favicon"]
    end
    T -->|"dice cómo se ve cada nombre"| C
```

**Cómo leerlo:** el programa pone nombres a las piezas. El tema dice cómo se ve cada nombre. Ninguno necesita mirar dentro del otro.

## Paso 1. Comprueba que todo funciona

Arranca con `docker compose up -d --build`. Entra en <http://localhost:8080> con `ana` / `gimnasio` y crea una rutina.

**Qué aprendes:** partes de una app que funciona. Si algo falla después, sabrás que no venías roto.

## Paso 2. Busca colores en las vistas

Abre `web-socios/app/Views/rutinas/index.php`.

**Mira:** verás nombres como `tarjeta` o `boton-principal`. No verás ningún color.
Las clases cortas (`flex`, `gap-4`) solo colocan las cosas.

**Qué aprendes:** la vista dice **qué es** cada cosa, no **cómo se ve**.

## Paso 3. Cambia un color en el navegador

Pulsa `F12`, elige la etiqueta `html` y en la consola escribe:

```js
document.documentElement.style.setProperty('--c-primary', 'orange')
```

**Mira:** cambian todos los botones principales a la vez. Recarga y vuelve a estar como antes.

**Qué aprendes:** los colores están en un solo sitio, con nombre. A eso se le llama **token**.

## Paso 4. Sigue el camino del tema

```mermaid
sequenceDiagram
    participant N as Navegador
    participant W as Web PHP
    participant A as API
    N->>W: quiero ver mis rutinas
    W->>A: dame mis rutinas
    W->>A: ¿qué tema me toca?
    A-->>W: colores, letra y logo
    W-->>N: la pantalla, ya pintada
```

**Cómo leerlo:** son dos preguntas distintas. Una trae los datos y otra el aspecto.

1. Abre <http://localhost:8000/temas/activo/socios>. Ahí está el aspecto, ya convertido en CSS.
2. En `web-socios/app/ayudas.php` busca `function tema()`.
3. En `web-socios/app/Views/layout.php` busca `tema()`.

**Qué aprendes:** la web solo tiene un punto de unión con el tema. Si la API no lo da, usa el diseño de `public/css`.

## Paso 5. Cambia los colores con un tema tuyo

Sigue los pasos del **Taller** en [temas/README.md](temas/README.md) hasta ver tu tema en la web.
Antes de diseñar, lee [DISENO-WEB.md](DISENO-WEB.md).

**Qué aprendes:** has cambiado la web sin abrir un solo `.php`.

## Paso 6. Cambia las formas

Crea `temas/mi-tema/theme.css`:

```css
.tarjeta { border-width: 3px; border-radius: 0; }
.titulo { text-transform: uppercase; }
```

Guárdalo en el taller, míralo en el escaparate y vuelve a publicarlo.

**Qué aprendes:** con `DESIGN.md` cambias los valores. Con `theme.css`, la forma de las piezas.

## Paso 7. Intenta romper la web

Añade a tu `theme.css` esta línea y compruébalo:

```css
.boton { display: none; }
```

**Mira:** la API lo rechaza. Prueba también `opacity: 0` o `position: fixed`. Luego borra esas líneas.

**Qué aprendes:** el contrato tiene reglas. Un tema **decora**: no puede esconder ni tapar.

## Paso 8. Demuestra que no has cambiado el programa

```bash
docker compose exec api python independencia.py
```

**Mira:** pide las mismas pantallas con cada tema. Si quitas el aspecto, el HTML es idéntico.

**Qué aprendes:** esto es **bajo acoplamiento**. Y se puede comprobar, no hay que creérselo.

## Después: mejora las normas

Sigue [TAREA-NORMAS.md](TAREA-NORMAS.md).

## Quién toca qué

| Quiero… | Dónde | ¿Puede romper la app? |
|---|---|---|
| Otro color o letra | `DESIGN.md` | No |
| Otra forma | `theme.css` | No |
| Otro logo | `logo.svg` | No |
| Un botón o un texto nuevo | Vistas PHP | Sí: es programar |
| Un dato nuevo | API y base de datos | Sí: es programar |

## Las tres palabras

| Palabra | Dónde la has visto |
|---|---|
| **Sencillez** | Un tema es una carpeta con uno a cuatro ficheros |
| **Modularidad** | Cada tema va en su carpeta. Se sube, se cambia y se borra solo |
| **Bajo acoplamiento** | Programa y tema solo comparten una lista de nombres |

## Hecho cuando

- [ ] Sé explicar qué es el contrato y dónde está su lista ([CONTRATO.md](CONTRATO.md)).
- [ ] Mi tema se ve en la web de socios.
- [ ] La API ha rechazado mi intento de esconder un botón.
- [ ] `independencia.py` dice que cambiar de tema no cambia lo que hace la web.
- [ ] No he tocado ningún `.php` ni la API.
