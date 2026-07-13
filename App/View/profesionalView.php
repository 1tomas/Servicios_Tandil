<?php
// App/View/profesionalView.php

require_once __DIR__ . '/../../vendor/autoload.php';
use Smarty\Smarty;

class profesionalView {

    private $smarty;

    function __construct() {
        $this->smarty = new Smarty();
    }

    function showPanel($profesional, $servicios = null, $exito = null, $error = null) {
        $this->smarty->assign('profesional', $profesional);
        $this->smarty->assign('servicios',   $servicios);
        $this->smarty->assign('exito',       $exito);
        $this->smarty->assign('error',       $error);
        $this->smarty->display('./Templates/Profesional/panel.tpl');
    }

    function redirectPanel($exito = '') {
        $url = BASE_URL . 'profesional/panel';
        if ($exito) {
            $url .= '?exito=' . urlencode($exito);
        }
        header("Location: " . $url);
        exit();
    }
}
