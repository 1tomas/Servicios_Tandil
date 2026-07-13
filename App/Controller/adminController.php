<?php
// App/Controller/adminController.php

require_once './App/Model/usuariosModel.php';
require_once './App/Model/serviciosModel.php';
require_once './App/Model/resenasModel.php';
require_once './App/View/adminView.php';
include_once './Helpers/auth.helper.php';

class adminController {

    private $usuariosModel;
    private $serviciosModel;
    private $resenasModel;
    private $view;
    private $authHelper;

    function __construct() {
        $this->usuariosModel  = new usuariosModel();
        $this->serviciosModel = new serviciosModel();
        $this->resenasModel   = new resenasModel();
        $this->view           = new adminView();
        $this->authHelper     = new AuthHelper();
    }

    // ── PANEL PRINCIPAL ───────────────────────────────────────────────────────

    function showHome() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $statsUsuarios      = $this->usuariosModel->contarEstados();
        $statsServicios     = $this->serviciosModel->contarEstados();
        $pendientes         = $this->usuariosModel->getUsuariosPendientes();
        $perfilesPendientes = $this->usuariosModel->getPerfilesPendientes();

        $this->view->showHome($statsUsuarios, $statsServicios, $pendientes, $perfilesPendientes);
    }

    // ── VALIDACIÓN DE DOCUMENTOS ──────────────────────────────────────────────

    function verValidacion($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $profesional = $this->usuariosModel->getUsuario($id);
        $this->view->showValidacion($profesional);
    }

    // ── MODERACIÓN DE PERFILES ────────────────────────────────────────────────

    function aprobarPerfil($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $this->usuariosModel->aprobarPerfil($id);

        header("Location: " . BASE_URL . "home");
        exit();
    }

    // ── GESTIÓN DE CATEGORÍAS ─────────────────────────────────────────────────

    function categoriasHome() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $categorias          = $this->serviciosModel->getCategoriasComoObjetos();
        $categoriasHuerfanas = $this->serviciosModel->getCategoriasHuerfanas();

        $this->view->showCategorias($categorias, $categoriasHuerfanas);
    }

    function editCategoria() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $viejo_nombre = $_REQUEST['viejo_nombre'] ?? '';
        $nuevo_nombre = trim($_REQUEST['nuevo_nombre'] ?? '');

        if (!empty($viejo_nombre) && !empty($nuevo_nombre)) {
            $this->serviciosModel->renombrarCategoria($viejo_nombre, $nuevo_nombre);
        }

        header("Location: " . BASE_URL . "categoriasHome");
        exit();
    }

    function restaurarCategoria($nombre) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $nombre = urldecode($nombre);
        $this->serviciosModel->restaurarCategoria($nombre);

        header("Location: " . BASE_URL . "categoriasHome");
        exit();
    }

    function deleteCategoria($nombre) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $nombre = urldecode($nombre);
        $this->serviciosModel->deleteCategoria($nombre);

        header("Location: " . BASE_URL . "categoriasHome");
        exit();
    }

    // ── MODERACIÓN DE RESEÑAS ─────────────────────────────────────────────────

    function eliminarResena($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $this->resenasModel->deleteResena($id);

        header("Location: " . BASE_URL . "home");
        exit();
    }
}
