<?php
// app/controllers/EstudianteController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Cuenta.php';

class EstudianteController {
    private $cuentaModel;

    public function __construct() {
        $this->cuentaModel = new Cuenta();
        $this->verificarSesion();
    }

    // CONSULTAR: ver los datos del propio perfil
    public function verPerfil() {
        $idCuenta = $_SESSION['usuario_id'];
        $cuenta = $this->cuentaModel->obtenerPorId($idCuenta);
        require __DIR__ . '/../views/estudiante/perfil.php';
    }

    // Redirige de vuelta al perfil con un código de error o de éxito
    private function volverAlPerfil($clave, $valor) {
        header("Location: EstudianteController.php?action=verPerfil&" . $clave . "=" . $valor);
        exit();
    }

    // ACTUALIZAR: procesar los cambios del propio perfil
    public function actualizarPerfil() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
            $this->volverAlPerfil('error', 'sesion_expirada');
        }

        $idCuenta       = $_SESSION['usuario_id'];
        $nombreCompleto = trim(strip_tags($_POST['nombre_completo'] ?? ''));
        $correo         = trim($_POST['correo'] ?? '');
        $contrasenia    = trim($_POST['contrasenia'] ?? '');
        $contraActual   = $_POST['contrasenia_actual'] ?? '';

        if ($nombreCompleto === '' || $correo === '') {
            $this->volverAlPerfil('error', 'campos_vacios');
        }
        if (mb_strlen($nombreCompleto) > 100) {
            $this->volverAlPerfil('error', 'nombre_largo');
        }
        if (!$this->cuentaModel->correoEsValido($correo)) {
            $this->volverAlPerfil('error', 'correo_invalido');
        }

        // Para cambiar la contraseña hay que conocer la actual, y la nueva debe ser segura
        if ($contrasenia !== '') {
            if (!$this->cuentaModel->verificarPassword($idCuenta, $contraActual)) {
                $this->volverAlPerfil('error', 'password_actual_incorrecta');
            }
            if (!$this->cuentaModel->passwordEsValida($contrasenia)) {
                $this->volverAlPerfil('error', 'password_invalida');
            }
        }

        $exito = $this->cuentaModel->actualizar($idCuenta, $nombreCompleto, $correo, $contrasenia !== '' ? $contrasenia : null);
        if ($exito) {
            $_SESSION['usuario_nombre'] = $nombreCompleto;
            $this->volverAlPerfil('mensaje', 'actualizado');
        }
        $this->volverAlPerfil('error', 'actualizacion_fallida');
    }

    // ELIMINAR: el propio usuario borra su cuenta (nunca la de otro).
    // Solo por POST, con token y confirmando con su contraseña.
    public function eliminarPerfil() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
            $this->volverAlPerfil('error', 'sesion_expirada');
        }
        $idCuenta = $_SESSION['usuario_id'];

        if (!$this->cuentaModel->verificarPassword($idCuenta, $_POST['contrasenia_confirmar'] ?? '')) {
            $this->volverAlPerfil('error', 'password_eliminar_incorrecta');
        }
        if (!$this->cuentaModel->eliminar($idCuenta)) {
            $this->volverAlPerfil('error', 'eliminar_fallido');
        }

        $_SESSION = [];
        session_destroy();
        header("Location: ../views/public/login.php?mensaje=cuenta_eliminada");
        exit();
    }

    // Verificar que exista una sesión activa
    private function verificarSesion() {
        requerirSesion('Estudiante');
    }
}

// Enrutador para ejecutar la acción enviada por URL (?action=...)
if (isset($_GET['action'])) {
    $controller = new EstudianteController();

    switch ($_GET['action']) {
        case 'verPerfil':
            $controller->verPerfil();
            break;
        case 'actualizarPerfil':
            $controller->actualizarPerfil();
            break;
        case 'eliminarPerfil':
            $controller->eliminarPerfil();
            break;
    }
}
?>