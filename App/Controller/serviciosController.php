<?php
// App/Controller/serviciosController.php

require_once './App/Model/serviciosModel.php';
require_once './App/Model/usuariosModel.php';
require_once './App/View/serviciosView.php';
include_once './Helpers/auth.helper.php';

class serviciosController {

    private $serviciosModel;
    private $usuariosModel;
    private $view;
    private $authHelper;

    function __construct() {
        $this->serviciosModel = new serviciosModel();
        $this->usuariosModel = new usuariosModel();
        $this->view          = new serviciosView();
        $this->authHelper    = new AuthHelper();
    }

    // ── LISTADO Y DETALLE ─────────────────────────────────────────────────────

    function showHome() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $servicios  = $this->serviciosModel->getServicios();
        $usuarios   = $this->usuariosModel->getUsuariosByRol('prestador');
        $categorias = $this->serviciosModel->getCategorias();

        $this->view->showServicios($servicios, $usuarios, $categorias);
    }

    function getServicio($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $servicio   = $this->serviciosModel->getServicio($id);
        $usuarios   = $this->usuariosModel->getUsuariosByRol('prestador');
        $categorias = $this->serviciosModel->getCategorias();

        $this->view->showOneServicio($servicio, $usuarios, $categorias);
    }

    // ── CREACIÓN Y EDICIÓN (admin) ────────────────────────────────────────────

    function createServicio() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $titulo      = trim($_REQUEST['titulo']      ?? '');
        $descripcion = trim($_REQUEST['descripcion'] ?? '');
        $categoria   = trim($_REQUEST['categoria']   ?? '');
        $precio      = $_REQUEST['precio']           ?? 0;
        $prestadorId = $_REQUEST['prestador_id']     ?? '';

        if (empty($titulo) || empty($prestadorId)) {
            echo 'Error: título y prestador son obligatorios.';
            return;
        }

        $this->serviciosModel->insertServicio($titulo, $descripcion, $categoria, $precio, $prestadorId);
        $this->view->redirectServiciosHome();
    }

    function editServicio($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $titulo      = trim($_REQUEST['titulo']      ?? '');
        $descripcion = trim($_REQUEST['descripcion'] ?? '');
        $categoria   = trim($_REQUEST['categoria']   ?? '');
        $precio      = $_REQUEST['precio']           ?? 0;
        $estado      = $_REQUEST['estado']           ?? 'aprobado';

        if (empty($titulo)) {
            echo 'Error: el título es obligatorio.';
            return;
        }

        $this->serviciosModel->updateServicio($titulo, $descripcion, $categoria, $precio, $estado, $id);
        $this->view->redirectServiciosHome();
    }

    function deleteServicio($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $this->serviciosModel->deleteServicio($id);
        $this->view->redirectServiciosHome();
    }

    // ── MODERACIÓN DE PROPUESTAS ──────────────────────────────────────────────

    function pendientes() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $serviciosPendientes = $this->serviciosModel->getServiciosPendientes();
        $this->view->showPendientes($serviciosPendientes);
    }

    function aprobar($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $servicio = $this->serviciosModel->getServicio($id);
        $this->serviciosModel->aprobarServicio($id);

        // Notificar al prestador
        if ($servicio) {
            $prestador = $this->usuariosModel->getUsuario($servicio->prestador_id);
            require_once './Helpers/mailer.helper.php';
            enviarEmail(
                $prestador->email,
                $prestador->nombre . ' ' . $prestador->apellido,
                '✅ Tu servicio fue aprobado — AppServicios',
                mailServicioAprobado($prestador->nombre, $servicio->titulo)
            );
        }

        header("Location: " . BASE_URL . "serviciosPendientes");
        exit();
    }

    function rechazar($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkAdmin();

        $motivo   = trim($_REQUEST['motivo_rechazo'] ?? 'No cumple con las pautas de la plataforma.');
        $servicio = $this->serviciosModel->getServicio($id);
        $this->serviciosModel->rechazarServicio($id, $motivo);

        // Notificar al prestador
        if ($servicio) {
            $prestador = $this->usuariosModel->getUsuario($servicio->prestador_id);
            require_once './Helpers/mailer.helper.php';
            enviarEmail(
                $prestador->email,
                $prestador->nombre . ' ' . $prestador->apellido,
                '❌ Tu servicio necesita ajustes — AppServicios',
                mailServicioRechazado($prestador->nombre, $servicio->titulo, $motivo)
            );
        }

        header("Location: " . BASE_URL . "serviciosPendientes");
        exit();
    }

    // ── PROPUESTA DEL PRESTADOR ───────────────────────────────────────────────

    function proponer() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['readyLogged']) || $_SESSION['rol'] !== 'prestador') {
            header("Location: " . BASE_URL . "login");
            exit();
        }

        $titulo      = trim($_REQUEST['titulo']      ?? '');
        $descripcion = trim($_REQUEST['descripcion'] ?? '');
        $categoria   = trim($_REQUEST['categoria']   ?? '');
        $precio      = $_REQUEST['precio']           ?? 0;
        $prestadorId = $_SESSION['id'];

        if (empty($titulo) || empty($categoria)) {
            header("Location: " . BASE_URL . "profesional/panel?error=" . urlencode("El título y la categoría son obligatorios."));
            exit();
        }

        // La categoría tiene que ser una de las que el administrador definió;
        // así el admin siempre puede validar que el servicio corresponda a su rubro.
        if (!in_array($categoria, $this->serviciosModel->getCategorias(), true)) {
            header("Location: " . BASE_URL . "profesional/panel?error=" . urlencode("Elegí una categoría válida de la lista."));
            exit();
        }

        $this->serviciosModel->crearServicioPendiente($titulo, $descripcion, $categoria, $precio, $prestadorId);

        header("Location: " . BASE_URL . "profesional/panel?exito=" . urlencode("Tu propuesta de servicio fue enviada a revisión."));
        exit();
    }
}
