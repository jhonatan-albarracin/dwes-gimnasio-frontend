# El sistema de diseño: DESIGN.md, agentes de IA y Tailwind

## DESIGN.md: el documento más importante

**Cada tema tiene su `DESIGN.md`.** Es su sistema de diseño: define todo el estilo. Si algo no está claro, manda este fichero.

Lo leen las personas, la app y los agentes de IA.

| Parte | Qué lleva | Quién la usa |
|---|---|---|
| Datos entre `---` | Colores claro y oscuro, letra y esquinas | La app, que los convierte en CSS |
| Texto con apartados | El porqué: para quién es, cuándo usar cada color, qué no hacer | Tú y el agente de IA |

Los apartados siguen este orden: `Overview`, `Colors`, `Typography`, `Layout`, `Elevation & Depth`, `Shapes`, `Components` y `Do's and Don'ts`. Mira el de `backend/temas/basico/DESIGN.md`.

Sigue un formato abierto, [DESIGN.md](https://www.npmjs.com/package/@google/design.md), que aún está en versión *alpha*: puede cambiar. Separar `light` y `dark` es una decisión nuestra.

## Trabajar con un agente de IA

```mermaid
flowchart LR
    D["DESIGN.md<br/>el estilo"] --> A["Agente de IA"]
    C["CONTRATO.md<br/>las reglas"] --> A
    A --> T["theme.css, logo<br/>y favicon"]
    T --> V["Comprobar"]
    D --> V
    V -->|falla| A
    V -->|bien| S["Subir el tema"]
```

**Cómo leerlo:** el agente lee el estilo y las reglas, hace los ficheros y se comprueban. Si fallan, se corrigen.

| Agente | Cómo sabe qué hacer |
|---|---|
| OpenCode | Lee `AGENTS.md` y tiene la skill `crear-tema` |
| Codex | Lee `AGENTS.md` |
| Claude Code | Lee `CLAUDE.md`, que le manda a `AGENTS.md` |
| Otro | Escríbele: «Lee AGENTS.md antes de empezar» |

Peticiones que funcionan bien:

- «Lee `temas/mi-tema/DESIGN.md` y haz que `theme.css` lo cumpla».
- «Quiero un estilo más serio. Cambia primero `DESIGN.md` y después lo demás».

Cambia **primero** el `DESIGN.md`. Así el documento y la web no se separan.

Solo OpenCode tiene aquí limitado dónde escribe: fuera de `temas/` pide permiso o lo tiene bloqueado. Con otro agente, revisa qué ficheros ha cambiado.

## Tailwind CSS

[Tailwind CSS](https://tailwindcss.com/) da clases cortas ya hechas, para escribir mucho menos CSS. Aquí usamos la versión 4.

| En las vistas | Ejemplo | Quién lo toca |
|---|---|---|
| Clases de Tailwind: colocan | `flex gap-4 px-4` | Quien programa |
| Nombres del contrato: dan el aspecto | `tarjeta`, `boton-principal` | El tema |

Para hacer un tema **no necesitas saber Tailwind**: solo CSS básico.

Ojo: aquí Tailwind funciona en el navegador, para no instalar nada. En una web real se compila antes de publicarla.

## Por qué así salen temas profesionales

| Lo que haces | Lo que consigues |
|---|---|
| Escribir el `DESIGN.md` primero | Un estilo coherente y explicado |
| Usar un formato abierto | Otras herramientas y agentes lo entienden |
| Dar nombre a los colores | Cambias uno y cambia en toda la web |
| Respetar el contrato | La app no se rompe |
| Comprobar antes de subir | Se lee bien en claro y en oscuro |
| Pasar las normas de WCAG y UI-UX | Menos barreras y menos errores |
| Un tema, una carpeta | Fácil de mantener, copiar y borrar |

Que sea profesional depende también de tu criterio. Revisa siempre el resultado en el navegador.

Puedes validar tu documento con la herramienta del formato (necesita Node):

```bash
npx @google/design.md lint temas/mi-tema/DESIGN.md
```
