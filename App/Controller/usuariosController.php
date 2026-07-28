<?php
// App/Controller/usuariosController.php

require_once './App/Model/usuariosModel.php';
require_once './App/View/usuariosView.php';
include_once './Helpers/auth.helper.php';

class usuariosController {

    private $model;
    private $view;
    private $authHelper;

    function __construct() {
        $this->model      = new usuariosModel();
        $this->view       = new usuariosView();
        $this->authHelper = new AuthHelper();
    }

    // ── LISTADO Y DETALLE ─────────────────────────────────────────────────────

    function showHome() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $filtroRol = $_REQUEST['rol'] ?? '';
        $usuarios  = $filtroRol
            ? $this->model->getUsuariosByRol($filtroRol)
            : $this->model->getUsuarios();

        $this->view->showUsuarios($usuarios, $filtroRol);
    }

    function getUsuario($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $usuario = $this->model->getUsuario($id);
        $this->view->showOneUsuario($usuario);
    }

    // ── EDICIÓN ───────────────────────────────────────────────────────────────

    function editUsuario($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $nombre   = trim($_REQUEST['nombre']   ?? '');
        $apellido = trim($_REQUEST['apellido'] ?? '');
        $dni      = trim($_REQUEST['dni']      ?? '');
        $email    = strtolower(trim($_REQUEST['email'] ?? ''));
        $rol      = $_REQUEST['rol'] ?? 'cliente';

        if (empty($nombre) || empty($apellido) || empty($dni) || empty($email)) {
            $usuario = $this->model->getUsuario($id);
            $this->view->showEditUsuario($usuario, 'Completá todos los campos.');
            return;
        }
        if ($this->model->existeDni($dni, $id)) {
            $usuario = $this->model->getUsuario($id);
            $this->view->showEditUsuario($usuario, 'Ese DNI ya está en uso.');
            return;
        }
        if ($this->model->existeEmail($email, $id)) {
            $usuario = $this->model->getUsuario($id);
            $this->view->showEditUsuario($usuario, 'Ese email ya está en uso.');
            return;
        }

        $this->model->updateUsuario($nombre, $apellido, $dni, $email, $rol, $id);
        $this->view->redirectUsuariosHome();
    }

    // ── ESTADO Y ELIMINACIÓN ──────────────────────────────────────────────────

    function toggleUsuario($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $usuario     = $this->model->getUsuario($id);
        $nuevoEstado = $usuario->activo ? 0 : 1;
        $this->model->toggleActivo($id, $nuevoEstado);

        $this->view->redirectUsuariosHome();
    }

    function deleteUsuario($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $this->model->eliminarUsuario($id);
        $this->view->redirectUsuariosHome();
    }

    // ── VALIDACIÓN DE DOCUMENTOS ──────────────────────────────────────────────

    function validarDocumento($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $usuario = $this->model->getUsuario($id);
        $this->model->validarDocumento($id);

        // Notificar al profesional por email
        require_once './Helpers/mailer.helper.php';
        enviarEmail(
            $usuario->email,
            $usuario->nombre . ' ' . $usuario->apellido,
            '✅ Tu identidad fue verificada en AppServicios',
            mailDocumentoAprobado($usuario->nombre)
        );

        $this->view->redirectHome();
    }

    function rechazarDocumento($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $motivo  = trim($_REQUEST['motivo'] ?? 'No especificado');
        $usuario = $this->model->getUsuario($id);
        $this->model->rechazarDocumento($id, $motivo);

        // Notificar al profesional por email
        require_once './Helpers/mailer.helper.php';
        enviarEmail(
            $usuario->email,
            $usuario->nombre . ' ' . $usuario->apellido,
            '❌ Tu documentación necesita correcciones — AppServicios',
            mailDocumentoRechazado($usuario->nombre, $motivo)
        );

        $this->view->redirectHome();
    }
}
