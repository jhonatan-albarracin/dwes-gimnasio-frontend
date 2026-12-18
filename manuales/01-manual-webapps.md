# Manual de uso de las webs del gimnasio

Para quien usa el ejercicio. Cuenta qué hace cada pantalla.

## Arrancar

En la carpeta del ejercicio:

```bash
docker compose up -d --build
```

| Qué | Dirección | Usuario | Contraseña |
|---|---|---|---|
| Web de socios | <http://localhost:8080> | `ana` o `rocky` | `gimnasio` |
| Web de gestión | <http://localhost:8081> | `admin` | `gimnasio` |
| API y su documentación | <http://localhost:8000/docs> | | |

Para parar: `docker compose down`. Solo puede haber una sesión abierta por usuario.

## Web de socios

### Entrar

![Pantalla de entrada de socios](img/socios-1-entrar.png)

Escribe usuario y contraseña y pulsa **Entrar**.

### Ver ejercicios

![Catálogo de ejercicios](img/socios-2-ejercicios.png)

Puedes buscar por nombre, músculo o equipamiento. **Play** mueve la animación.
El dibujo y las etiquetas dicen qué músculos trabajas.

### Crear una rutina

![Formulario de rutina nueva](img/socios-3-nueva-rutina.png)

Pon un nombre, marca ejercicios, indica series y repeticiones y pulsa **Guardar rutina**.

### Ver la rutina

![Rutina guardada](img/socios-4-rutina.png)

Desde aquí puedes **Cambiar** o **Borrar** la rutina.

### Mi cuenta

![Cambio de contraseña](img/socios-5-mi-cuenta.png)

Pulsa tu nombre arriba para cambiar la contraseña.

### Modo claro y oscuro

![Catálogo en modo oscuro](img/socios-6-modo-oscuro.png)

El selector de arriba tiene **Sistema**, **Claro** y **Oscuro**.

## Web de gestión

### Entrar

![Pantalla de entrada de gestión](img/gestion-1-entrar.png)

Solo entra el personal del gimnasio.

### Usuarios

![Lista de usuarios](img/gestion-2-usuarios.png)

![Alta de usuario](img/gestion-3-alta.png)

Da de alta socios o personal. Para dar de baja, edita y desmarca **Activo**.

### Ejercicios

![Lista de ejercicios](img/gestion-4-ejercicios.png)

![Formulario de ejercicio](img/gestion-5-ejercicio.png)

Añade o cambia ejercicios, sus músculos y su imagen.

### Temas

![Temas instalados](img/gestion-6-temas.png)

Aquí están los temas publicados. Cada web puede usar uno distinto.
También puedes subir un ZIP, descargar un tema o borrar uno que no esté en uso.

## Taller de diseño

Es tu espacio de trabajo. Nada cambia en el gimnasio hasta que publicas.

### 1. Empezar un borrador

![Crear un borrador](img/taller-1-nuevo.png)

Pon un nombre en minúsculas, elige de qué tema partir y pulsa **Empezar**.
Se crea la carpeta `temas/tu-tema/`.

### 2. Mirar el escaparate

![Escaparate del tema](img/taller-2-escaparate.png)

El escaparate enseña las piezas del gimnasio con tu tema.
Los botones cambian entre **Claro**, **Oscuro**, **Móvil** y **Ordenador**.

![Escaparate en vista móvil](img/taller-3-movil.png)

### 3. Cambiar los ficheros

![Edición de los ficheros del tema](img/taller-4-ficheros.png)

Cambia `DESIGN.md` y `theme.css`, sube logo y favicon y pulsa **Guardar y revisar**.

### 4. Leer la revisión

![Informe de normas con un fallo](img/taller-5-revision.png)

Cada línea es una norma. **Pasa**, **Falla** (no deja publicar) o **Aviso** (decides tú).

### 5. Publicar

![Revisión a mano y publicación](img/taller-6-publicar.png)

Marca las seis comprobaciones a mano y pulsa **Publicar en el gimnasio**.
Después ve a **Temas** y elige en qué web usarlo.

## Si algo va mal

| Qué pasa | Qué hacer |
|---|---|
| La web se ve rara y no puedes volver | `docker compose exec api python temas.py reset` |
| Te saca a la pantalla de entrada | Alguien ha entrado con tu usuario: vuelve a entrar |
| El botón **Publicar** está apagado | Hay una norma que falla: míralo en la revisión |
| Quieres los datos como al principio | `docker compose exec api python db.py` (borra rutinas y usuarios nuevos) |
