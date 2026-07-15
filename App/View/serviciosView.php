<?php
// App/View/serviciosView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class serviciosView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
        $this->smarty->escape_html = true; // Previene XSS: escapa HTML por defecto en todas las variables
    }

    function showServicios($servicios, $usuarios, $categorias) {
        $this->smarty->assign('servicios',  $servicios);
        $this->smarty->assign('usuarios',   $usuarios);
        $this->smarty->assign('categorias', $categorias);
        $this->smarty->display('./Templates/Servicios/home.tpl');
    }

    function showOneServicio($servicio, $usuarios, $categorias) {
        $this->smarty->assign('servicio',   $servicio);
        $this->smarty->assign('usuarios',   $usuarios);
        $this->smarty->assign('categorias', $categorias);
        $this->smarty->display('./Templates/Servicios/show.tpl');
    }

    function showPendientes($pendientes) {
        $this->smarty->assign('pendientes', $pendientes);
        $this->smarty->display('./Templates/Servicios/pendientes.tpl');
    }

    function redirectServiciosHome() {
        header("Location: " . BASE_URL . 'serviciosHome');
        exit();
    }
}