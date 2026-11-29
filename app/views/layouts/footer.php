<footer class="footer">
    <div class="footer-content">
        <!-- Columna 1: Marca -->
        <div class="footer-col brand-col">
            <img src="<?php echo BASE_URL; ?>public/assets/img/logo/logo.png" alt="SaberWeb Logo" class="logo-img">
            <p>Plataforma para practicar con simulacros tipo ICFES Saber 11° y UNAL.</p>
        </div>

        <!-- Columna 2: Ayuda -->
        <div class="footer-col">
            <h4>Ayuda</h4>
            <ul>
                <li><a href="<?php echo urlSugerencias(); ?>">Sugerencias y reportes</a></li>
                <li><a href="<?php echo BASE_URL; ?>app/views/public/legal.php#fuentes">Fuente de las preguntas</a></li>
            </ul>
        </div>

        <!-- Columna 3: Enlaces -->
        <div class="footer-col">
            <h4>Enlaces</h4>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>public/index.php">Inicio</a></li>
                <li><a href="<?php echo urlSimulacros(); ?>">Simulacros</a></li>
                <li><a href="<?php echo urlResultados(); ?>">Resultados</a></li>
            </ul>
        </div>

        <!-- Columna 4: Legal -->
        <div class="footer-col">
            <h4>Legal</h4>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>app/views/public/legal.php#terminos">Términos y condiciones</a></li>
                <li><a href="<?php echo BASE_URL; ?>app/views/public/legal.php#privacidad">Política de privacidad</a></li>
                <li><a href="<?php echo BASE_URL; ?>app/views/public/legal.php#cookies">Política de cookies</a></li>
            </ul>
        </div>

        <!-- Columna 5: llamada a la acción (cambia según quién navega) -->
        <div class="footer-col CTA-col">
            <?php $rolPie = $_SESSION['usuario_rol'] ?? null; ?>
            <?php if ($rolPie === 'Estudiante'): ?>
                <h4>¡Sigue practicando!</h4>
                <p>Presenta un nuevo simulacro y mira cómo mejoras.</p>
                <a href="<?php echo urlSimulacros(); ?>" class="btn-footer-cta">Ver simulacros</a>
            <?php elseif ($rolPie === 'Administrador'): ?>
                <h4>Panel de administración</h4>
                <p>Gestiona simulacros, preguntas y reportes.</p>
                <a href="<?php echo BASE_URL; ?>app/views/admin/dashboard_admin.php" class="btn-footer-cta">Ir al panel</a>
            <?php else: ?>
                <h4>¿Listo para empezar?</h4>
                <p>Regístrate gratis y comienza tu preparación hoy mismo.</p>
                <a href="<?php echo BASE_URL; ?>app/views/public/registro.php" class="btn-footer-cta">Regístrate ahora</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <p>&copy; 2026 SaberWeb. Todos los derechos reservados.</p>
    </div>
</footer>