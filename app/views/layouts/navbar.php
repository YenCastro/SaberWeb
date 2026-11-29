<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$paginaActual = basename($_SERVER['PHP_SELF']);
$rol = $_SESSION['usuario_rol'] ?? null;

// Numeritos del menú: notificaciones sin leer (estudiante) o reportes pendientes (admin).
// Si algo falla, simplemente no se muestra el número.
$numNotificaciones = 0;
$numPendientes = 0;
try {
    if ($rol === 'Estudiante') {
        require_once ROOT_PATH . 'app/models/Notificacion.php';
        $numNotificaciones = (new Notificacion())->contarNoLeidas($_SESSION['usuario_id']);
    } elseif ($rol === 'Administrador') {
        require_once ROOT_PATH . 'app/models/Reporte.php';
        $numPendientes = (new Reporte())->contarPendientes();
    }
} catch (Throwable $e) {
}
?>
<header class="navbar">
    <div class="logo">
        <a href="<?php echo BASE_URL; ?>public/index.php">
            <img src="<?php echo BASE_URL; ?>public/assets/img/logo/logo.png" alt="SaberWeb Logo" class="logo-img">
        </a>
    </div>

    <!-- Botón del menú (solo se ve en pantallas pequeñas) -->
    <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Abrir o cerrar el menú" aria-expanded="false">
        <i class="fa-solid fa-bars"></i>
    </button>

    <?php if ($rol === 'Administrador'): ?>

        <!-- NAVBAR ADMINISTRADOR -->
        <nav class="nav-links">
            <a href="<?php echo BASE_URL; ?>app/views/admin/dashboard_admin.php" class="<?php echo ($paginaActual === 'dashboard_admin.php') ? 'active' : ''; ?>">Panel</a>
            <a href="<?php echo BASE_URL; ?>app/views/admin/simulacros.php" class="<?php echo ($paginaActual === 'simulacros.php') ? 'active' : ''; ?>">Simulacros</a>
            <a href="<?php echo BASE_URL; ?>app/views/admin/preguntas.php" class="<?php echo ($paginaActual === 'preguntas.php') ? 'active' : ''; ?>">Preguntas</a>
            <a href="<?php echo BASE_URL; ?>app/views/admin/reportes.php" class="<?php echo ($paginaActual === 'reportes.php') ? 'active' : ''; ?>">Reportes<?php if ($numPendientes > 0): ?><span class="nav-badge" title="Reportes pendientes"><?php echo min($numPendientes, 99); ?></span><?php endif; ?></a>
        </nav>
        <div class="auth-buttons user-buttons">
            <span class="navbar-profile">
                <i class="fa-solid fa-circle-user"></i>
                <span class="navbar-saludo"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
            </span>
            <a href="<?php echo BASE_URL; ?>app/controllers/AuthController.php?action=logout" class="btn-outline btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
            </a>
        </div>

    <?php elseif ($rol === 'Estudiante'): ?>

        <!-- NAVBAR ESTUDIANTE -->
        <nav class="nav-links">
            <a href="<?php echo BASE_URL; ?>app/views/estudiante/dashboard_estudiante.php" class="<?php echo ($paginaActual === 'dashboard_estudiante.php') ? 'active' : ''; ?>">Inicio</a>
            <a href="<?php echo BASE_URL; ?>app/views/estudiante/simulacros.php" class="<?php echo ($paginaActual === 'simulacros.php') ? 'active' : ''; ?>">Simulacros</a>
            <a href="<?php echo BASE_URL; ?>app/views/estudiante/historial.php" class="<?php echo ($paginaActual === 'historial.php' || $paginaActual === 'resultado.php') ? 'active' : ''; ?>">Resultados</a>
            <a href="<?php echo BASE_URL; ?>app/views/estudiante/reportar.php" class="<?php echo ($paginaActual === 'reportar.php') ? 'active' : ''; ?>">Sugerencias</a>
        </nav>
        <div class="auth-buttons user-buttons">
            <a href="<?php echo BASE_URL; ?>app/views/estudiante/notificaciones.php" class="navbar-bell <?php echo ($paginaActual === 'notificaciones.php') ? 'active' : ''; ?>"
               aria-label="Notificaciones<?php echo $numNotificaciones > 0 ? ' (' . $numNotificaciones . ' sin leer)' : ''; ?>">
                <i class="fa-regular fa-bell"></i>
                <?php if ($numNotificaciones > 0): ?><span class="nav-badge"><?php echo min($numNotificaciones, 99); ?></span><?php endif; ?>
            </a>
            <a href="<?php echo BASE_URL; ?>app/controllers/EstudianteController.php?action=verPerfil" class="navbar-profile <?php echo ($paginaActual === 'perfil.php' || $paginaActual === 'EstudianteController.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-circle-user"></i>
                <span class="navbar-saludo"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
            </a>
            <a href="<?php echo BASE_URL; ?>app/controllers/AuthController.php?action=logout" class="btn-outline btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
            </a>
        </div>

    <?php else: ?>

        <!-- NAVBAR PÚBLICO (sin sesión) -->
        <nav class="nav-links">
            <a href="<?php echo BASE_URL; ?>public/index.php" class="<?php echo ($paginaActual === 'index.php') ? 'active' : ''; ?>">Inicio</a>
            <a href="<?php echo urlSimulacros(); ?>">Simulacros</a>
            <a href="<?php echo urlResultados(); ?>">Resultados</a>
        </nav>
        <div class="auth-buttons">
            <a href="<?php echo BASE_URL; ?>app/views/public/login.php" class="btn-outline">Iniciar Sesión</a>
            <a href="<?php echo BASE_URL; ?>app/views/public/registro.php" class="btn-primary">Regístrate</a>
        </div>

    <?php endif; ?>
</header>
<script>
    // Abre y cierra el menú en celulares
    (function () {
        var cabecera = document.querySelector('header.navbar');
        var boton = document.getElementById('nav-toggle');
        if (!cabecera || !boton) return;
        boton.addEventListener('click', function () {
            var abierto = cabecera.classList.toggle('abierto');
            boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
    })();
</script>
