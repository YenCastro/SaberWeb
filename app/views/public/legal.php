<?php
// app/views/public/legal.php : términos, privacidad, cookies y fuentes (página pública)
require_once __DIR__ . '/../../config/config.php';

$tituloPagina = 'Información legal - SaberWeb';
$hojasCss     = ['public/legal.css'];
include ROOT_PATH . 'app/views/layouts/header.php';
?>
<main class="legal-main">
    <h1>Información legal</h1>
    <p class="legal-aviso">SaberWeb es un <strong>proyecto académico</strong> desarrollado en el SENA. Estos textos explican, de forma sencilla, cómo funciona la plataforma; no constituyen asesoría legal.</p>

    <nav class="legal-indice" aria-label="Contenido">
        <a href="#terminos">Términos y condiciones</a>
        <a href="#privacidad">Privacidad</a>
        <a href="#cookies">Cookies</a>
        <a href="#fuentes">Fuente de las preguntas</a>
    </nav>

    <section id="terminos" class="legal-seccion">
        <h2>Términos y condiciones</h2>
        <ul>
            <li>SaberWeb ofrece simulacros de práctica para prepararse para el examen Saber 11.° (ICFES) y el examen de admisión de la Universidad Nacional de Colombia (UNAL).</li>
            <li>Es una plataforma <strong>independiente</strong>: no está afiliada al Icfes ni a la Universidad Nacional, y sus simulacros <strong>no son exámenes oficiales</strong>.</li>
            <li>El puntaje que verás es el <strong>porcentaje de preguntas acertadas</strong>. No equivale al puntaje oficial del ICFES y no predice un resultado real.</li>
            <li>Eres responsable de la información de tu cuenta y de mantener tu contraseña en secreto.</li>
            <li>No uses la plataforma para dañarla, intentar acceder a cuentas de otras personas ni copiar masivamente su contenido.</li>
            <li>Si encuentras un error en una pregunta, puedes reportarlo desde la revisión de tu resultado.</li>
            <li>El servicio puede cambiar o interrumpirse, ya que es un proyecto en desarrollo.</li>
        </ul>
    </section>

    <section id="privacidad" class="legal-seccion">
        <h2>Política de privacidad</h2>
        <p><strong>Qué datos guardamos:</strong> tu nombre, tu correo electrónico, tu contraseña, tus respuestas y resultados en los simulacros, y los reportes o sugerencias que envíes, junto con las notificaciones que recibas.</p>
        <p><strong>Para qué los usamos:</strong> solo para que la plataforma funcione: iniciar tu sesión, calcular y mostrarte tus resultados, y responder tus reportes.</p>
        <p><strong>Tu contraseña</strong> se guarda cifrada (con <em>hash</em>), nunca en texto plano. Nadie, ni la administración, puede verla.</p>
        <p><strong>No vendemos ni compartimos</strong> tus datos con terceros.</p>
        <p><strong>Servicios externos:</strong> las páginas cargan tipografías e íconos desde servicios externos (Google Fonts y cdnjs), que pueden recibir datos técnicos como tu dirección IP.</p>
        <p><strong>Tus derechos:</strong> puedes ver y corregir tus datos en <em>Mi perfil</em> y eliminar tu cuenta cuando quieras. Al eliminarla se borran también tus resultados, respuestas, reportes y notificaciones. Estos principios se inspiran en la Ley 1581 de 2012 sobre protección de datos personales en Colombia.</p>
    </section>

    <section id="cookies" class="legal-seccion">
        <h2>Política de cookies</h2>
        <p>SaberWeb usa <strong>una sola cookie</strong>, necesaria para mantener tu sesión iniciada (<code>PHPSESSID</code>). Se elimina al cerrar el navegador o al cerrar sesión. No usamos cookies de publicidad ni de seguimiento.</p>
    </section>

    <section id="fuentes" class="legal-seccion">
        <h2>Fuente de las preguntas</h2>
        <p>Cada simulacro indica en su descripción de dónde provienen sus preguntas. Las preguntas pueden ser elaboradas para este proyecto o tomadas de material de práctica publicado por el Icfes, que se cita como fuente y se usa con fines académicos y sin ánimo de lucro. Los derechos de ese material pertenecen a sus autores.</p>
        <p>Si eres titular de algún contenido y quieres que se retire o se corrija, escríbenos desde <a href="<?php echo urlSugerencias(); ?>">Sugerencias y reportes</a>.</p>
    </section>

    <p class="legal-autora">Proyecto desarrollado por Alexandra Castro · SENA · 2026</p>
</main>

<?php include ROOT_PATH . 'app/views/layouts/footer.php'; ?>
</body>
</html>
