<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Cuenta.php';

class AuthController {
    private $cuentaModel;

    public function __construct() {
        $this->cuentaModel = new Cuenta();
    }

    // Límite de intentos de inicio de sesión fallidos (por sesión de navegador)
    const MAX_INTENTOS = 5;
    const MINUTOS_BLOQUEO = 5;

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_valido()) {
                header("Location: ../views/public/registro.php?error=sesion_expirada");
                exit();
            }
            $nombre   = trim(strip_tags($_POST['nombre'] ?? ''));
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (!empty($nombre) && !empty($email) && !empty($password)) {

                if (mb_strlen($nombre) > 100) {
                    header("Location: ../views/public/registro.php?error=nombre_largo");
                    exit();
                }
                if (!$this->cuentaModel->correoEsValido($email)) {
                    header("Location: ../views/public/registro.php?error=correo_invalido");
                    exit();
                }

                // Validar requisitos de la contraseña ANTES de intentar registrar
                if (!$this->cuentaModel->passwordEsValida($password)) {
                    header("Location: ../views/public/registro.php?error=password_invalida");
                    exit();
                }

                $exito = $this->cuentaModel->registrar($nombre, $email, $password);

                if ($exito) {
                    header("Location: ../views/public/login.php?mensaje=registro_exitoso");
                    exit();
                } else {
                    header("Location: ../views/public/registro.php?error=correo_existente");
                    exit();
                }
            } else {
                header("Location: ../views/public/registro.php?error=campos_vacios");
                exit();
            }
        }
    }


    // Procesar el inicio de sesión
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_valido()) {
                header("Location: ../views/public/login.php?error=sesion_expirada");
                exit();
            }
            // ¿Está bloqueado por demasiados intentos fallidos?
            if (($_SESSION['login_bloqueo'] ?? 0) > time()) {
                header("Location: ../views/public/login.php?error=demasiados_intentos");
                exit();
            }

            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (!empty($email) && !empty($password)) {
                $usuario = $this->cuentaModel->login($email, $password);

                if ($usuario) {
                    // Nuevo identificador de sesión al entrar: evita la "fijación de sesión"
                    session_regenerate_id(true);
                    unset($_SESSION['login_intentos'], $_SESSION['login_bloqueo']);

                    // Crear variables de sesión
                    $_SESSION['usuario_id']     = $usuario['id_cuenta'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre_completo'];
                    $_SESSION['usuario_rol']    = $usuario['rol'];

                    // Redirigir según el rol
                    if ($usuario['rol'] === 'Administrador') {
                        header("Location: ../views/admin/dashboard_admin.php");
                    } else {
                        header("Location: ../views/estudiante/dashboard_estudiante.php");
                    }
                    exit();
                } else {
                    // Contar el intento fallido y frenar un poco al que prueba contraseñas
                    $_SESSION['login_intentos'] = ($_SESSION['login_intentos'] ?? 0) + 1;
                    if ($_SESSION['login_intentos'] >= self::MAX_INTENTOS) {
                        $_SESSION['login_bloqueo']  = time() + self::MINUTOS_BLOQUEO * 60;
                        $_SESSION['login_intentos'] = 0;
                    }
                    usleep(300000);
                    header("Location: ../views/public/login.php?error=autenticacion_fallida");
                    exit();
                }
            } else {
                header("Location: ../views/public/login.php?error=campos_vacios");
                exit();
            }
        }
    }

    // Procesar el cierre de sesión
    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        header("Location: ../views/public/login.php?mensaje=sesion_cerrada");
        exit();
    }
} 

// Enrutador para ejecutar la acción enviada por URL (?action=...)
if (isset($_GET['action'])) {
    $controller = new AuthController();

    if ($_GET['action'] === 'registrar') {
        $controller->registrar();
    } elseif ($_GET['action'] === 'login') {
        $controller->login();
    } elseif ($_GET['action'] === 'logout') {
        $controller->logout();
    }
}
?>