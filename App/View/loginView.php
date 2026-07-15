<?php
// App/View/loginView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class loginView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
        $this->smarty->escape_html = true; // Previene XSS: escapa HTML por defecto en todas las variables
    }

    function showLogin($error = '') {
        $this->smarty->assign('titulo', 'Iniciar sesión');
        $this->smarty->assign('error',  $error);
        $this->smarty->display('./Templates/Auth/login.tpl');
    }

    function showRegister($error = '', $datosPrevios = []) {
        $defaults = [
            'nombre'   => '',
            'apellido' => '',
            'dni'      => '',
            'telefono' => '',
            'email'    => '',
            'rol'      => 'cliente',
        ];
        $datos = array_merge($defaults, $datosPrevios);

        $this->smarty->assign('titulo', 'Crear cuenta');
        $this->smarty->assign('error',  $error);
        $this->smarty->assign('datos',  $datos);
        $this->smarty->display('./Templates/Auth/register.tpl');
    }

    function redirectByRol($rol) {
        if ($rol === 'admin') {
            header("Location: " . BASE_URL . "home");
        } elseif ($rol === 'prestador') {
            header("Location: " . BASE_URL . "profesional/panel");
        } else {
            header("Location: " . BASE_URL . "catalogo");
        }
        exit();
    }

    function redirectHome() {
        header("Location: " . BASE_URL . 'home');
        exit();
    }

    function redirectLogin() {
        header("Location: " . BASE_URL . 'login');
        exit();
    }

    function showEstatica($template) {
        $this->smarty->display($template);
    }
}
