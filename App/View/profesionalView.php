<?php
// App/View/profesionalView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class profesionalView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
        $this->smarty->escape_html = true; // Previene XSS: escapa HTML por defecto en todas las variables
    }

    function showPanel($profesional, $servicios = null, $exito = null, $error = null, $categorias = []) {
        $this->smarty->assign('profesional', $profesional);
        $this->smarty->assign('servicios',   $servicios);
        $this->smarty->assign('exito',       $exito);
        $this->smarty->assign('error',       $error);
        $this->smarty->assign('categorias',  $categorias);
        $this->smarty->display('./Templates/Profesional/panel.tpl');
    }

    function redirectPanel($exito = '', $error = '') {
        $url = BASE_URL . 'profesional/panel';
        $params = [];
        if ($exito) $params[] = 'exito=' . urlencode($exito);
        if ($error) $params[] = 'error=' . urlencode($error);
        if ($params) $url .= '?' . implode('&', $params);
        header("Location: " . $url);
        exit();
    }
}
