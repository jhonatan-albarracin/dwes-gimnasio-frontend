# Haz tu primer tema

El ejercicio completo está en [README.md](../README.md). Antes, lee [SISTEMA-DE-DISENO.md](../SISTEMA-DE-DISENO.md) (el `DESIGN.md` de cada tema), [GUIA.md](../GUIA.md) (por qué funciona) y [CONTRATO.md](../CONTRATO.md) (qué puedes cambiar) y [DISENO-WEB.md](../DISENO-WEB.md) (cómo diseñar bien).

## Pasos en el taller

1. Arranca todo: `docker compose up -d --build`
2. Entra en <http://localhost:8081> con `admin` / `gimnasio` → **Taller**.
3. Escribe el nombre `mi-tema` y pulsa **Empezar**.
4. Cambia el nombre y un color en `DESIGN.md`. Pulsa **Guardar y revisar**.
5. Mira el escaparate en claro, oscuro y móvil.
6. Corrige lo que falle en la revisión.
7. Haz la revisión a mano y pulsa **Publicar en el gimnasio**.
8. En **Temas**, pulsa **Usar en la web de socios**. Abre <http://localhost:8080>.

Tu borrador es la carpeta `temas/mi-tema/`: también puedes editarla con VS Code.

## Hecho cuando

- [ ] Mi tema pasa las normas.
- [ ] La web de socios usa mi tema y la de gestión sigue con otro.
- [ ] Se lee bien en modo claro y en modo oscuro.
- [ ] Has puesto tu logo y tu favicon.
- [ ] No has tocado ningún fichero `.php`.

## Con OpenCode

Si no tienes OpenCode instalado, sáltate esta parte.

1. Abre una terminal en la carpeta del ejercicio y escribe `opencode`.
2. Pide, por ejemplo: «Crea un tema para un gimnasio de escalada, con colores tierra».
3. Abre su borrador en el taller y sigue desde el paso 5.

OpenCode escribe en `temas/`. Para lo demás te pide permiso o lo tiene bloqueado. No escribas en el chat claves ni datos personales.

## Con Open Design (opcional)

[Open Design](https://open-design.ai/es/) ayuda a diseñar y puede usar OpenCode.
Lo siguiente se consultó en su web el 18 de diciembre de 2026; compruébalo antes de usarlo.

- En Linux no tiene instalador: hay que arrancarlo desde su código.
- Recoge datos de uso de serie. Desactívalo en **Settings → Privacy**.
- Su servicio en la nube no es para menores de 18 años.

Puedes pegarle tu `DESIGN.md` para empezar. Lo que salga, guárdalo en tu carpeta y compruébalo.

## Si algo va mal

| Qué pasa | Qué hacer |
|---|---|
| La web se ve rara y no puedes volver | `docker compose exec api python temas.py reset` |
| «El YAML está mal escrito» | Mira esa línea: comillas, espacios o un `:` |
| «Contraste…» | Oscurece la letra o aclara el fondo (o al revés) |
| «Es un tema de serie» | Cambia el nombre de tu carpeta |
