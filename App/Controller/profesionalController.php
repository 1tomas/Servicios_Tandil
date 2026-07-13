<?php
// App/Controller/profesionalController.php

require_once './App/Model/usuariosModel.php';
require_once './App/Model/serviciosModel.php';
require_once './App/View/profesionalView.php';
include_once './Helpers/auth.helper.php';

class profesionalController {

    private $usuariosModel;
    private $serviciosModel;
    private $view;
    private $authHelper;

    function __construct() {
        $this->usuariosModel  = new usuariosModel();
        $this->serviciosModel = new serviciosModel();
        $this->view           = new profesionalView();
        $this->authHelper     = new AuthHelper();
    }

    // ── PANEL PRINCIPAL ───────────────────────────────────────────────────────

    function panel() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        if ($_SESSION['rol'] !== 'prestador') {
            header("Location: " . BASE_URL . 'catalogo');
            exit();
        }

        $profesional         = $this->usuariosModel->getUsuario($_SESSION['id']);
        $serviciosPropuestos = $this->serviciosModel->getServiciosByPrestador($_SESSION['id']);
        $mensajeExito        = $_GET['exito'] ?? null;
        $mensajeError        = $_GET['error'] ?? null;

        $this->view->showPanel($profesional, $serviciosPropuestos, $mensajeExito, $mensajeError);
    }

    // ── PERFIL PÚBLICO ────────────────────────────────────────────────────────

    function guardarPerfil() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        $id             = $_SESSION['id'];
        $rubro          = trim($_REQUEST['rubro']        ?? '');
        $descripcion    = trim($_REQUEST['descripcion']  ?? '');
        $whatsapp       = trim($_REQUEST['whatsapp']     ?? '');
        $telefono       = trim($_REQUEST['telefono']     ?? '');
        $acepta_resenas = isset($_REQUEST['acepta_resenas']) ? 1 : 0;

        $cambioRubro = $this->usuariosModel->updatePerfilProfesional($id, $rubro, $descripcion, $whatsapp, $telefono, $acepta_resenas);

        if (!empty($_FILES['foto_perfil']['tmp_name'])) {
            $ruta = $this->subirImagen($_FILES['foto_perfil'], 'perfil_' . $id);
            if ($ruta) {
                $this->usuariosModel->updateFotoPerfil($id, $ruta);
            }
        }

        $mensaje = $cambioRubro
            ? 'Perfil actualizado. Como cambiaste tu rubro, tu perfil quedó oculto hasta que un administrador lo revise.'
            : 'Perfil actualizado correctamente.';

        $this->view->redirectPanel($mensaje);
    }

    // ── DOCUMENTOS DE IDENTIDAD ───────────────────────────────────────────────

    function subirDocumentos() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        $id = $_SESSION['id'];

        $frente      = $this->subirImagen($_FILES['dni_frente']  ?? [], 'frente_'      . $id) ?: null;
        $dorso       = $this->subirImagen($_FILES['dni_dorso']   ?? [], 'dorso_'       . $id) ?: null;
        $selfie      = $this->subirImagen($_FILES['selfie']      ?? [], 'selfie_'      . $id) ?: null;
        $comprobante = $this->subirImagen($_FILES['comprobante'] ?? [], 'comprobante_' . $id) ?: null;

        $this->usuariosModel->updateDocumentosProfesional($id, $frente, $dorso, $selfie, $comprobante);
        $this->view->redirectPanel();
    }

    // ── HELPER ────────────────────────────────────────────────────────────────

    private function subirImagen($file, $nombreBase) {
        if (empty($file['tmp_name'])) return false;

        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $permitidos)) return false;
        if ($file['size'] > 8 * 1024 * 1024) return false;

        $ext     = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nombre  = $nombreBase . '_' . time() . '.' . $ext;
        $destino = './Public/uploads/docs/' . $nombre;

        if (!is_dir('./Public/uploads/docs/')) {
            mkdir('./Public/uploads/docs/', 0755, true);
        }

        return move_uploaded_file($file['tmp_name'], $destino) ? $nombre : false;
    }
}
