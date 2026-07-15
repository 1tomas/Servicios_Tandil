<?php
// App/View/clienteView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class clienteView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
        $this->smarty->escape_html = true; // Previene XSS: escapa HTML por defecto en todas las variables
    }

    function showCatalogo($profesionales, $rubros, $rubroActivo, $busqueda = '', $pagina = 1, $totalPaginas = 1) {
        $this->smarty->assign('profesionales', $profesionales);
        $this->smarty->assign('rubros',        $rubros);
        $this->smarty->assign('rubro_activo',  $rubroActivo);
        $this->smarty->assign('busqueda',      $busqueda);
        $this->smarty->assign('pagina',        $pagina);
        $this->smarty->assign('total_paginas', $totalPaginas);
        $this->smarty->display('./Templates/Cliente/catalogo.tpl');
    }

    function showProfesional($profesional, $resenas, $yaReseno, $servicios = []) {
        $this->smarty->assign('profesional', $profesional);
        $this->smarty->assign('resenas',     $resenas);
        $this->smarty->assign('ya_reseno',   $yaReseno);
        $this->smarty->assign('servicios',   $servicios);
        $this->smarty->display('./Templates/Cliente/perfilProfesional.tpl');
    }

    function showMiPerfil($usuario, $error = '', $exito = '') {
        $this->smarty->assign('usuario', $usuario);
        $this->smarty->assign('error',   $error);
        $this->smarty->assign('exito',   $exito);
        $this->smarty->display('./Templates/Cliente/miPerfil.tpl');
    }

    function redirectCatalogo() {
        header("Location: " . BASE_URL . 'catalogo');
        exit();
    }

    function redirectProfesional($id, $msg = '') {
        $url = BASE_URL . 'verProfesional/' . $id;
        if ($msg) {
            $url .= '?msg=' . urlencode($msg);
        }
        header("Location: " . $url);
        exit();
    }
}
