<?php
// App/View/adminView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class adminView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
    }

    function showHome($statsUsuarios, $statsServicios, $pendientes, $perfilesPendientes = []) {
        $this->smarty->assign('stats_usuarios',      $statsUsuarios);
        $this->smarty->assign('stats_servicios',     $statsServicios);
        $this->smarty->assign('pendientes',          $pendientes);
        $this->smarty->assign('perfiles_pendientes', $perfilesPendientes);
        $this->smarty->display('./Templates/Admin/home.tpl');
    }

    function showValidacion($profesional) {
        $this->smarty->assign('profesional', $profesional);
        $this->smarty->display('./Templates/Admin/validacion.tpl');
    }

    function showCategorias($categorias, $categoriasHuerfanas = []) {
        $this->smarty->assign('categorias',$categorias);
        $this->smarty->assign('categorias_huerfanas', $categoriasHuerfanas);
        $this->smarty->display('./Templates/Admin/categorias.tpl');
    }
}
