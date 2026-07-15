<?php
// App/Controller/loginController.php

require_once './App/Model/usuariosModel.php';
require_once './App/View/loginView.php';
include_once './Helpers/auth.helper.php';

class loginController {

    private $usuariosModel;
    private $view;
    private $authHelper;

    function __construct() {
        $this->usuariosModel = new usuariosModel();
        $this->view       = new loginView();
        $this->authHelper = new AuthHelper();
    }

    // ── INICIO DE SESIÓN ──────────────────────────────────────────────────────

    function login() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['readyLogged'])) {
            $this->view->redirectByRol($_SESSION['rol']);
            return;
        }
        $this->view->showLogin();
    }

    function loginVerify() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $email    = trim($_REQUEST['email'] ?? '');
        $password = $_REQUEST['password']   ?? '';

        if (empty($email) || empty($password)) {
            $this->view->showLogin('Completá todos los campos.');
            return;
        }

        $intentos = $this->usuariosModel->contarIntentosFallidos($email);
        if ($intentos >= usuariosModel::LOGIN_MAX_INTENTOS) {
            $minutos = $this->usuariosModel->minutosHastaProximoIntento($email);
            $this->view->showLogin("Demasiados intentos fallidos. Esperá $minutos minuto(s) e intentá de nuevo.");
            return;
        }

        $usuario = $this->usuariosModel->getUsuarioByEmail($email);

        if ($usuario && password_verify($password, $usuario->password_hash)) {
            $this->usuariosModel->limpiarIntentosFallidos($email);
            session_regenerate_id(true);
            $_SESSION['readyLogged'] = true;
            $_SESSION['id']          = $usuario->id;
            $_SESSION['nombre']      = $usuario->nombre . ' ' . $usuario->apellido;
            $_SESSION['rol']         = $usuario->rol;
            $this->view->redirectByRol($usuario->rol);
        } else {
            $this->usuariosModel->registrarIntentoFallido($email);
            $this->view->showLogin('Email o contraseña incorrectos.');
        }
    }

    function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        $this->view->redirectLogin();
    }

    // ── REGISTRO ──────────────────────────────────────────────────────────────

    function register() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['readyLogged'])) {
            $this->view->redirectByRol($_SESSION['rol']);
            return;
        }
        $this->view->showRegister();
    }

    function registerVerify() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $nombre    = trim($_REQUEST['nombre']    ?? '');
        $apellido  = trim($_REQUEST['apellido']  ?? '');
        $dni       = trim($_REQUEST['dni']       ?? '');
        $telefono  = trim($_REQUEST['telefono']  ?? '');
        $email     = strtolower(trim($_REQUEST['email'] ?? ''));
        $password  = $_REQUEST['password']       ?? '';
        $password2 = $_REQUEST['password2']      ?? '';
        $rol       = $_REQUEST['rol']            ?? 'cliente';

        // Valores ya tipeados por el usuario, para repoblar el formulario si algo falla
        // (nunca se repuebla la contraseña, por seguridad).
        $datosPrevios = [
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'dni'      => $dni,
            'telefono' => $telefono,
            'email'    => $email,
            'rol'      => $rol,
        ];

        if (empty($nombre) || empty($apellido) || empty($dni) || empty($telefono) || empty($email) || empty($password)) {
            $this->view->showRegister('Completá todos los campos.', $datosPrevios);
            return;
        }
        if ($password !== $password2) {
            $this->view->showRegister('Las contraseñas no coinciden.', $datosPrevios);
            return;
        }
        if (strlen($password) < 8) {
            $this->view->showRegister('La contraseña debe tener al menos 8 caracteres.', $datosPrevios);
            return;
        }
        if ($this->usuariosModel->existeEmail($email)) {
            $this->view->showRegister('Ya existe una cuenta con ese email.', $datosPrevios);
            return;
        }
        if ($this->usuariosModel->existeDni($dni)) {
            $this->view->showRegister('Ya existe una cuenta con ese DNI.', $datosPrevios);
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->usuariosModel->insertUsuario($nombre, $apellido, $dni, $email, $hash, $rol, $telefono);

        $this->view->redirectLogin();
    }

    // ── PÁGINAS LEGALES ───────────────────────────────────────────────────────

    function terminos() {
        $this->view->showEstatica('./Templates/Legal/terminos.tpl');
    }

    function privacidad() {
        $this->view->showEstatica('./Templates/Legal/privacidad.tpl');
    }
}
