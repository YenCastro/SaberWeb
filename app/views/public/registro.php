<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaberWeb - Crear Cuenta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/public/registro.css">
</head>

<body class="auth-body">

    <main class="auth-container">
        <div class="auth-card">

            <!-- PANEL IZQUIERDO -->
            <div class="auth-sidebar">
                <div class="sidebar-top">
                    <span class="welcome-badge">Crea tu cuenta</span>
                    <h1>Comienza tu <span class="highlight-text">camino al éxito</span> hoy</h1>
                    <p>Regístrate para realizar simulacros ilimitados, medir tu desempeño y alcanzar tu mejor puntaje.</p>
                </div>

                <div class="sidebar-footer">
                    <div class="shield-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <strong>Tu progreso, siempre seguro</strong>
                        <p>Protegemos tu privacidad para que te concentres en tu aprendizaje.</p>
                    </div>
                </div>
            </div>

            <!-- PANEL DERECHO (FORMULARIO) -->
            <div class="auth-form-container">
                <a href="../../../public/index.php" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Volver al inicio
                </a>

                <div class="form-header">
                    <h2>Crear Cuenta</h2>
                    <p>Ingresa tus datos para registrarte</p>
                </div>

                <!-- MENSAJES DE ALERTA PROVENIENTES DEL CONTROLADOR -->
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-error">
                        <?php 
                            if ($_GET['error'] === 'correo_existente') echo "El correo electrónico ya se encuentra registrado.";
                            if ($_GET['error'] === 'campos_vacios') echo "Por favor completa todos los campos obligatorios.";
                            if ($_GET['error'] === 'password_invalida') echo "La contraseña debe tener mínimo 8 caracteres, una mayúscula y un número.";
                            if ($_GET['error'] === 'correo_invalido') echo "Escribe un correo electrónico válido.";
                            if ($_GET['error'] === 'nombre_largo') echo "El nombre es muy largo (máximo 100 caracteres).";
                            if ($_GET['error'] === 'sesion_expirada') echo "Tu sesión expiró. Inténtalo de nuevo.";
                        ?>
                    </div>
                <?php endif; ?>

                <!-- APUNTA AL CONTROLADOR MEDIANTE POST -->
                <form class="auth-form" action="../../controllers/AuthController.php?action=registrar" method="POST">
                    <?php echo csrf_campo(); ?>
                    <div class="form-group">
                        <label for="nombre">Nombre Completo</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-user input-icon"></i>
                            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" placeholder="ejemplo@gmail.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <i class="fa-regular fa-eye-slash toggle-password" id="togglePassword"></i>
                        </div>
                        <span id="passwordHint" class="help-text">Mínimo 8 caracteres, una mayúscula y un número.</span>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-container">
                            <input type="checkbox" required>
                            <span class="checkmark"></span>
                            Acepto los <a href="legal.php#terminos" target="_blank" rel="noopener">Términos y Condiciones</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-submit">Registrarme</button>

                    <div class="divider">
                        <span>O continúa con</span>
                    </div>

                    <button type="button" class="btn-google">
                        <svg class="google-icon" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                        </svg>
                        Continuar con Google
                    </button>

                    <p class="redirect-text">¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a></p>
                </form>
            </div>
        </div>
    </main>

    <script src="../../../public/assets/js/public/registro.js"></script>
</body>

</html>