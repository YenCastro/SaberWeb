# SaberWeb

**SaberWeb** es una aplicación web para practicar con **simulacros tipo ICFES (Saber 11.°) y UNAL**, desarrollada como proyecto académico para el **SENA**.

La plataforma ofrece una experiencia parecida a un examen real: el estudiante presenta simulacros por sesiones y con temporizador, consulta su puntaje y su desempeño por área, revisa sus respuestas y reporta errores o sugerencias. El administrador crea y publica los simulacros.

> SaberWeb es una plataforma independiente: **no está afiliada al Icfes ni a la Universidad Nacional** y sus simulacros no son exámenes oficiales.

---

##  Características

###  Estudiantes

* Registro e inicio de sesión.
* Consulta y edición del perfil (cambiar la contraseña exige la actual) y eliminación de la cuenta.
* Listado de simulacros publicados.
* Examen con **temporizador**, una pregunta a la vez, área visible y navegador de preguntas.
* Las respuestas se **guardan automáticamente** y el intento se puede retomar si se sale.
* Resultado con puntaje, correctas, incorrectas y desempeño por área.
* **Revisión pregunta por pregunta** (qué marcó y cuál era la correcta) con filtros.
* **Historial** de intentos con estadísticas y gráfica de evolución.
* **Reportes** de errores o dudas sobre una pregunta y **sugerencias** generales.
* **Notificaciones** (respuesta a reportes y nuevos simulacros).

###  Administrador

* Crear, editar y eliminar simulacros (pruebas) y sus sesiones, con su duración.
* Crear, editar y eliminar preguntas con opciones de la A a la E y la respuesta correcta.
* Publicar y despublicar (el sistema valida que cada sesión tenga preguntas y que cada pregunta tenga una sola correcta).
* Gestionar reportes y sugerencias: cambiar su estado y responder al estudiante.
* Panel con resumen de la plataforma.

---

##  Cómo funcionan los simulacros

Una **prueba** (por ejemplo, "Simulacro ICFES 2026") se divide en **sesiones**, cada una con su duración. El ICFES se presenta en dos sesiones y el UNAL de corrido. Cada pregunta indica su área y se muestra durante el examen:

```text
Pregunta 37 de 90
Área: Matemáticas
```

* El **tiempo lo controla el servidor**: recargar la página no reinicia el reloj y no se aceptan respuestas pasado el tiempo.
* El **puntaje es el porcentaje de preguntas acertadas** (0 a 100). **No** equivale al puntaje oficial del ICFES. Las preguntas sin responder cuentan como incorrectas.
* Las respuestas correctas nunca se envían al navegador mientras el examen está en curso.

---

##  Tecnologías

| Tecnología | Uso                                        |
| ---------- | ------------------------------------------ |
| HTML5      | Estructura de las páginas                  |
| CSS3       | Diseño y estilos (responsive)              |
| JavaScript | Temporizador, guardado y filtros           |
| PHP 8      | Lógica del servidor (patrón MVC, PDO)      |
| MySQL      | Base de datos                              |
| XAMPP      | Servidor local (Apache + MySQL + phpMyAdmin) |

---

##  Estructura del proyecto

```text
SaberWeb/
├── index.php                  # redirige a public/index.php
├── app/
│   ├── config/                # config.php (rutas, sesión, ayudantes) y database.php (conexión)
│   ├── controllers/           # Auth, Estudiante, Admin, Simulacro, Reporte, Notificacion
│   ├── models/                # Cuenta, Prueba, Simulacro, Pregunta, Opcion, Resultado,
│   │                          # RespuestaEstudiante, Reporte, Notificacion
│   └── views/
│       ├── public/            # login, registro, información legal
│       ├── estudiante/        # simulacros, examen, resultado, historial, perfil, reportar, notificaciones
│       ├── admin/             # panel, simulacros, preguntas, reportes
│       └── layouts/           # header, navbar, footer
├── database/
│   ├── saberweb.sql          # base de datos completa para instalar desde cero
│   ├── migracion_dia1.sql    # solo para bases creadas con la versión antigua
│   └── migracion_dia6.sql    # solo para bases creadas con la versión antigua
├── public/
│   ├── index.php              # página de inicio
│   └── assets/                # css, js, img
└── README.md
```

---

##  Base de datos

Base de datos MySQL llamada `saberweb`. Tablas principales:

| Tabla | Para qué sirve |
| --- | --- |
| `cuentas` | Estudiantes y administradores (contraseña cifrada con *hash*) |
| `pruebas` | Examen completo: título, tipo (ICFES/UNAL), año y estado (Prueba/Publicado) |
| `simulacro` | Cada sesión de una prueba, con su duración en minutos |
| `preguntas` | Preguntas de una sesión, con su área |
| `opciones_rta` | Opciones de respuesta (A a E) y cuál es la correcta |
| `resultados` | Cada intento de un estudiante (En curso / Finalizado) con su puntaje |
| `respuestas_estudiante` | La opción que marcó en cada pregunta (una por pregunta) |
| `reportes` | Errores, dudas y sugerencias de los estudiantes |
| `notificaciones` | Avisos para el estudiante |

```text
cuentas ─┬─ resultados ── respuestas_estudiante ── preguntas ── opciones_rta
         ├─ reportes ───────────────────────────── preguntas
         └─ notificaciones

pruebas ── simulacro ── preguntas
              └──────── resultados
```

---

##  Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/YenCastro/SaberWeb.git
```

### 2. Ubicar el proyecto

Con **XAMPP**, copia la carpeta dentro de `C:\xampp\htdocs\`. El nombre de la carpeta puede ser cualquiera: las rutas se calculan solas.

### 3. Iniciar XAMPP

Activa **Apache** y **MySQL** en el panel de XAMPP.

### 4. Crear la base de datos

En `http://localhost/phpmyadmin`, pestaña **Importar**, elige `database/saberweb.sql` y pulsa **Importar**. El archivo crea la base `saberweb` con la estructura completa, dos cuentas de demostración y un simulacro de ejemplo.

### 5. Revisar la conexión

Abre `app/config/database.php`. Por defecto usa `root` sin contraseña (lo normal en XAMPP). Si tu MySQL usa otros datos, cámbialos ahí.

### 6. Abrir el proyecto

```text
http://localhost/<nombre-de-la-carpeta>/
```


---

##  Cuentas de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@saberweb.com` | `Admin1234` |
| Estudiante | `estudiante@saberweb.com` | `Estudiante1234` |

Son solo para pruebas: cámbialas o elimínalas si publicas el proyecto. Las contraseñas nuevas deben tener mínimo 8 caracteres, una mayúscula y un número.

---

##  Seguridad

* Contraseñas guardadas con `password_hash` (bcrypt).
* Consultas con **PDO y sentencias preparadas** (contra inyección SQL).
* Todo texto se escapa al mostrarlo (contra XSS).
* **Token CSRF** en todos los formularios que modifican datos.
* Control de acceso por rol en cada página y acción.
* Sesión: cookie `HttpOnly` y `SameSite`, nuevo identificador al iniciar sesión y límite de intentos de acceso fallidos.
* Cambiar la contraseña o eliminar la cuenta exige confirmar con la contraseña.
* Las carpetas internas (`app/config`, `app/models`, `database`) están bloqueadas desde el navegador.

---

##  Fuente de las preguntas

Cada simulacro indica en su descripción de dónde provienen sus preguntas. Las del simulacro de demostración fueron escritas para este proyecto. Si se usa material de práctica del Icfes, se cita como fuente y se emplea con fines académicos y sin ánimo de lucro.

---

##  Mejoras futuras

* Imágenes, tablas y gráficas en las preguntas (hoy solo texto).
* Explicación de cada respuesta en la revisión.
* Importar preguntas masivamente desde Excel/CSV.
* Reordenar preguntas y recuperar la contraseña por correo.
* Puntaje por áreas con la escala oficial del ICFES.

---

##  Autora

**Alexandra Castro**

Proyecto académico desarrollado para el **SENA**.

---

>  **SaberWeb** — Practica, prepárate y mejora tus resultados.
