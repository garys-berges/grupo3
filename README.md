# Grupo 3 – MediCitas

## Descripción del proyecto

MediCitas es la propuesta de una plataforma web pensada para acercar a los pacientes a los profesionales de la salud. La idea es que una persona pueda conocer las especialidades disponibles y solicitar una cita médica desde un formulario sencillo, indicando sus datos, la especialidad que necesita y la fecha y el horario que prefiere. Luego, el personal administrativo revisa la solicitud y confirma la cita.

## Fase 1: Maquetación

En esta primera etapa nos enfocamos en darle forma visual al sitio. Partimos de los wireframes que diseñamos como equipo y, a partir de ellos, construimos las páginas con HTML y CSS. Todavía no hay lógica de servidor ni base de datos; el objetivo de esta fase es definir cómo se ve MediCitas, cómo se organiza la información y cómo navega el usuario entre una página y otra.

Por ahora el sitio cuenta con una página de inicio (`index.html`), donde el paciente conoce la plataforma y las especialidades, y con la página para solicitar una cita (`solicitar-cita.html`), que contiene el formulario. Los bocetos están en la carpeta `Wireframes`, los estilos en `css` y los recursos gráficos en `imagenes`.

**Tecnologías:** HTML5 y CSS3.

## Fase 2: Interactividad con JavaScript

En esta segunda etapa el sitio cobra vida. Sobre la maquetación que construimos en la fase anterior, incorporamos JavaScript para que MediCitas responda a las acciones del usuario, y todo se ejecuta directamente en el navegador, sin servidor ni base de datos.

El código se organiza en archivos JavaScript externos, enlazados a nuestras páginas, que reúnen funciones propias encargadas de las distintas tareas. Gracias a ellos, el formulario de solicitud revisa que los datos obligatorios estén completos y bien escritos antes de enviarse, y muestra los mensajes de error en la misma página para que el paciente sepa qué corregir. Al completarlo correctamente, un aviso le recuerda que se trata de una demostración académica. El formulario también se adapta a lo que el paciente elige, mostrando los especialistas del área seleccionada.

Como componente dinámico incorporamos un filtro de búsqueda en la sección de especialidades de la página de inicio, que muestra solo las áreas que coinciden con lo que el usuario escribe. Además, cada especialidad funciona como acceso directo al formulario, que se abre con esa opción ya seleccionada.

**Tecnologías:** HTML5, CSS3 y JavaScript.

## Fase 3: Backend: login, sesiones y CRUD

En esta tercera etapa MediCitas se conecta a un servidor local y a una base de datos, de modo que la información deja de quedarse en el navegador. El alcance es acotado: un acceso con usuario y contraseña para el personal administrativo y la gestión completa de las citas, que son la entidad principal del proyecto.

La base de datos tiene dos tablas: `usuarios`, con las cuentas del personal, y `citas`, con las solicitudes de los pacientes. Cuando un paciente envía el formulario de solicitud, sus datos se revisan también en el servidor y la cita se guarda con estado pendiente. El personal entra desde el enlace "Acceso del personal" del pie de página; al iniciar sesión, el sistema recuerda quién es, lo saluda por su nombre en el panel y le permite cerrar sesión cuando termina. Desde ese panel puede ver todas las citas, filtrarlas por estado, agregar nuevas, editar sus datos o confirmarlas, y eliminarlas.

Las contraseñas se guardan cifradas, las consultas a la base de datos están protegidas contra inyección SQL y los formularios llevan un código de seguridad que impide envíos falsos.

**Tecnologías:** HTML5, CSS3, JavaScript, PHP y MySQL (XAMPP).

## Integrantes

| # | Integrante | Rol |
|---|------------|-----|
| ★ | **David Adames Castillo** | Líder |
| 2 | Roberto Arnaud Medina | Integrante |
| 3 | Garys Bergés Heyliger | Integrante |
| 4 | Yorbis Blanco Mora | Integrante |
| 5 | Fernando Estrella Domínguez | Integrante |
| 6 | Alber Montero Ramírez | Integrante |
| 7 | Josué Ramírez Álvarez | Integrante |
| 8 | Génesis Adriana Soto | Integrante |

## Organización del repositorio

El trabajo de cada etapa se encuentra en su propia rama: `fase-1-maquetacion`, `fase-2-javascript` y `fase-3-backend`. Al terminar cada fase, su rama se une a `main`. Cada integrante sube sus cambios desde su propia cuenta, de modo que el historial de commits refleja lo que aportó cada uno.

## Cómo ver el proyecto

Desde la Fase 3 el proyecto necesita un servidor local con PHP y MySQL. Con XAMPP:

1. Clona el repositorio dentro de la carpeta `htdocs` de XAMPP (por ejemplo, `C:\xampp\htdocs`):

       git clone https://github.com/garys-berges/grupo3.git

2. Abre el panel de XAMPP y enciende **Apache** y **MySQL**.
3. Entra en `http://localhost/phpmyadmin`, abre la pestaña **Importar** y carga el archivo `database/medicitas.sql`. Se crea la base `medicitas` con sus dos tablas y algunas citas de ejemplo.
4. Abre `http://localhost/grupo3/` en el navegador.
5. Para entrar al panel, usa el enlace **Acceso del personal** del pie de página con el usuario de prueba:
   - Usuario: `admin`
   - Contraseña: `MediCitas2026`

La conexión usa los datos que trae XAMPP por defecto (usuario `root` sin contraseña). Si tu MySQL tiene otra contraseña, crea el archivo `config/conexion.local.php` con tus datos, como se explica en `config/conexion.php`. Ese archivo no se sube al repositorio, para no publicar contraseñas reales.
