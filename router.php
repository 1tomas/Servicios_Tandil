<?php
// router.php

require_once './App/Config/database.php';
require_once './App/Controller/loginController.php';
require_once './App/Controller/adminController.php';
require_once './App/Controller/usuariosController.php';
require_once './App/Controller/serviciosController.php';
require_once './App/Controller/clienteController.php';
require_once './App/Controller/profesionalController.php';

define('BASE_URL', '//' . $_SERVER['SERVER_NAME'] . ':' . $_SERVER['SERVER_PORT'] . dirname($_SERVER['PHP_SELF']) . '/');

$action = !empty($_REQUEST['action']) ? $_REQUEST['action'] : 'catalogo';
$params = explode('/', $action);

$loginController       = new loginController();
$adminController       = new adminController();
$usuariosController    = new usuariosController();
$serviciosController   = new serviciosController();
$clienteController     = new clienteController();
$profesionalController = new profesionalController();

switch ($params[0]) {

    // ── AUTH ──────────────────────────────────────────────────────────────────
    case 'login':
        $loginController->login();
        break;
    case 'loginVerify':
        $loginController->loginVerify();
        break;
    case 'logout':
        $loginController->logout();
        break;
    case 'register':
        $loginController->register();
        break;
    case 'registerVerify':
        $loginController->registerVerify();
        break;

    // ── ADMIN: PANEL PRINCIPAL ────────────────────────────────────────────────
    case 'home':
        $adminController->showHome();
        break;

    // ── ADMIN: VALIDACIÓN DE DOCUMENTOS ──────────────────────────────────────
    case 'verValidacion':
        $adminController->verValidacion($params[1]);
        break;
    case 'aprobarPerfil':
        $adminController->aprobarPerfil($params[1]);
        break;

    // ── ADMIN: CATEGORÍAS ─────────────────────────────────────────────────────
    case 'categoriasHome':
        $adminController->categoriasHome();
        break;
    case 'editCategoria':
        $adminController->editCategoria();
        break;
    case 'restaurarCategoria':
        $adminController->restaurarCategoria($params[1]);
        break;
    case 'deleteCategoria':
        $adminController->deleteCategoria($params[1]);
        break;

    // ── ADMIN: USUARIOS ───────────────────────────────────────────────────────
    case 'usuariosHome':
        $usuariosController->showHome();
        break;
    case 'getUsuario':
        $usuariosController->getUsuario($params[1]);
        break;
    case 'editUsuario':
        $usuariosController->editUsuario($params[1]);
        break;
    case 'toggleUsuario':
        $usuariosController->toggleUsuario($params[1]);
        break;
    case 'deleteUsuario':
        $usuariosController->deleteUsuario($params[1]);
        break;
    case 'validarDocumento':
        $usuariosController->validarDocumento($params[1]);
        break;
    case 'rechazarDocumento':
        $usuariosController->rechazarDocumento($params[1]);
        break;

    // ── ADMIN: SERVICIOS ──────────────────────────────────────────────────────
    case 'serviciosHome':
        $serviciosController->showHome();
        break;
    case 'getServicio':
        $serviciosController->getServicio($params[1]);
        break;
    case 'createServicio':
        $serviciosController->createServicio();
        break;
    case 'editServicio':
        $serviciosController->editServicio($params[1]);
        break;
    case 'deleteServicio':
        $serviciosController->deleteServicio($params[1]);
        break;

    // ── ADMIN: MODERACIÓN DE SERVICIOS ────────────────────────────────────────
    case 'serviciosPendientes':
        $serviciosController->pendientes();
        break;
    case 'aprobarServicio':
        $serviciosController->aprobar($params[1]);
        break;
    case 'rechazarServicio':
        $serviciosController->rechazar($params[1]);
        break;

    // ── ADMIN: RESEÑAS ────────────────────────────────────────────────────────
    case 'eliminarResena':
        $adminController->eliminarResena($params[1]);
        break;

    // ── CLIENTE: CATÁLOGO Y PERFIL ────────────────────────────────────────────
    case 'catalogo':
        $clienteController->catalogo();
        break;
    case 'verProfesional':
        $clienteController->verProfesional($params[1]);
        break;
    case 'dejarResena':
        $clienteController->dejarResena($params[1]);
        break;
    case 'miPerfil':
        $clienteController->miPerfil();
        break;
    case 'guardarMiPerfil':
        $clienteController->guardarMiPerfil();
        break;

    // ── PROFESIONAL: PANEL ────────────────────────────────────────────────────
    case 'profesional':
        if (($params[1] ?? '') === 'panel') {
            $profesionalController->panel();
        } elseif (($params[1] ?? '') === 'guardarPerfil') {
            $profesionalController->guardarPerfil();
        } elseif (($params[1] ?? '') === 'subirDocumentos') {
            $profesionalController->subirDocumentos();
        }
        break;
    case 'proponer':
        $serviciosController->proponer();
        break;

    // ── DEFAULT ───────────────────────────────────────────────────────────────
    default:
        http_response_code(404);
        echo '404 - Página no encontrada';
        break;
}
