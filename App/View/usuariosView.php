<?php
// App/View/usuariosView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class usuariosView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
        $this->smarty->escape_html = true; // Previene XSS: escapa HTML por defecto en todas las variables
    }

    function showUsuarios($usuarios, $filtroRol = '') {
        $this->smarty->assign('usuarios',   $usuarios);
        $this->smarty->assign('filtro_rol', $filtroRol);
        $this->smarty->display('./Templates/Usuarios/home.tpl');
    }

    function showOneUsuario($usuario) {
        $this->smarty->assign('usuario', $usuario);
        $this->smarty->display('./Templates/Usuarios/show.tpl');
    }

    function showEditUsuario($usuario, $error = '') {
        $this->smarty->assign('usuario', $usuario);
        $this->smarty->assign('error',   $error);
        $this->smarty->assign('standalone', true);
        $this->smarty->display('./Templates/Usuarios/edit.tpl');
    }

    function redirectUsuariosHome() {
        header("Location: " . BASE_URL . 'usuariosHome');
        exit();
    }

    function redirectHome() {
        header("Location: " . BASE_URL . 'home');
        exit();
    }
}
