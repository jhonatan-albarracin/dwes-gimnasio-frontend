# El contrato: qué puede cambiar un tema

## La idea

```mermaid
flowchart LR
    T["Tu tema<br/>temas/mi-tema/"] -->|subes un ZIP| G["Web de gestión :8081"]
    G --> A["API :8000<br/>lo comprueba y lo guarda"]
    A -->|colores, letra, logo| S["Web de socios :8080"]
    A -->|colores, letra, logo| G
```

**Cómo leerlo:** tú haces una carpeta y la subes desde la web de gestión. La API la revisa. Cada web pregunta a la API qué tema le toca y se pinta con él. El código de las webs no cambia.

## Qué lleva un tema

| Fichero | ¿Hace falta? | Para qué |
|---|---|---|
| `DESIGN.md` | Sí | Colores, letra y esquinas, y la explicación de tu diseño |
| `logo.svg` o `logo.png` | No | El logo de la cabecera (máximo 200 KB) |
| `favicon.svg` o `favicon.png` | No | El icono de la pestaña (máximo 100 KB) |
| `theme.css` | No | Retoques: mover, agrandar, poner sombras |

El nombre de la carpeta lleva letras minúsculas, números y guiones. `basico` y `neon` ya están cogidos.

## DESIGN.md

Empieza con los datos entre dos líneas `---`. Debajo explicas tu diseño con palabras.
Copia el de `backend/temas/basico/DESIGN.md` y cámbialo.

Pon entre comillas los textos que lleven `:`. Si no, el fichero no se puede leer.

### Los colores

Van dos veces: `colors.light` (modo claro) y `colors.dark` (modo oscuro).

| Nombre | Dónde se ve |
|---|---|
| `background` | Fondo de la página |
| `surface` | Fondo de tarjetas y campos |
| `text` | Texto normal |
| `muted` | Texto secundario |
| `border` | Bordes |
| `primary` / `on-primary` | Botón principal / su texto |
| `header` / `on-header` | Cabecera / su texto |
| `danger` / `success` | Avisos de error / de correcto |
| `media` | Fondo de las animaciones |
| `muscle-main` | Músculo principal |
| `muscle-secondary` | Músculo secundario |
| `muscle-rest` | Resto del cuerpo |

### Que se lea

La API rechaza el tema si un texto se lee mal. Cada pareja necesita un contraste de 4.5:1 o más:
`text` sobre `background` y `surface`; `muted` sobre `surface` y `background`; `on-primary` sobre `primary`; `on-header` sobre `header`; `danger` y `success` sobre `surface`.

### Letra y esquinas

- `typography.body.fontFamily` y `typography.heading.fontFamily`: letras que ya tenga el ordenador (`Georgia, serif`).
- `rounded.sm`, `md` y `lg`: una medida como `8px`.

## theme.css: el contrato

`DESIGN.md` pone los colores. `theme.css` pone las formas. Solo puede tocar lo de estas dos listas.

**Piezas** (están en `web-socios/public/css/base.css`):

| Pieza | Qué es |
|---|---|
| `.app-header`, `.app-nav`, `.app-nav-fin`, `.logo` | Cabecera y menú |
| `.titulo` | Título de la página |
| `.tarjeta`, `.campo`, `.tabla` | Cajas, formularios y tablas |
| `.boton`, `.boton-principal`, `.boton-peligro` | Botones |
| `.aviso`, `.etiqueta`, `.enlace`, `.texto-suave` | Mensajes y textos |
| `.zona-media`, `.musculo`, `.cuerpo-contorno` | Animaciones y dibujo del cuerpo |

Puedes usar `:hover` y bajar a `a`, `th`, `td` o `tr`. Ejemplo: `.tabla th`.

**Propiedades:**

| Para qué | Cuáles |
|---|---|
| Bordes y sombra | `border` y sus variantes, `border-radius`, `box-shadow` |
| Letra | `font-family`, `font-size` (de 12px a 49px), `font-weight`, `font-style`, `letter-spacing` |
| Texto | `text-transform`, `text-align`, `text-decoration` |
| Huecos y orden | `margin`, `padding`, `gap`, `justify-content`, `align-items`, `flex-direction`, `order` |

No valen: otras piezas, otras propiedades, números negativos o de 4 cifras, comillas, `url(`, `calc(` ni `@`.
Así un tema no puede esconder un botón, tapar la pantalla ni traer cosas de otros servidores.

## Además, las normas

Para publicar, el tema pasa las normas de WCAG y UI-UX. Rechazan, por ejemplo:
cambiar el borde de `.campo`, quitar el subrayado de `.enlace`, usar `order` o `-reverse`,
huecos de más de 64px, sombras de más de 32px o mucha separación entre letras.
La lista completa está en [NORMAS.md](NORMAS.md).

## Lo que un tema no cambia

No cambia los textos, las pantallas ni lo que hace cada botón. Para eso hay que programar.
