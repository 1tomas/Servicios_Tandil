<?php
// App/Controller/clienteController.php

require_once './App/Model/usuariosModel.php';
require_once './App/Model/serviciosModel.php';
require_once './App/Model/resenasModel.php';
require_once './App/View/clienteView.php';
include_once './Helpers/auth.helper.php';

class clienteController {

    private $usuariosModel;
    private $serviciosModel;
    private $resenasModel;
    private $view;
    private $authHelper;

    function __construct() {
        $this->usuariosModel  = new usuariosModel();
        $this->serviciosModel = new serviciosModel();
        $this->resenasModel   = new resenasModel();
        $this->view           = new clienteView();
        $this->authHelper     = new AuthHelper();
    }

    // ── CATÁLOGO ──────────────────────────────────────────────────────────────

    function catalogo() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $rubro    = $_REQUEST['rubro']  ?? '';
        $busqueda = trim($_REQUEST['q'] ?? '');
        $pagina   = max(1, (int) ($_REQUEST['pagina'] ?? 1));

        $porPagina = 12;
        $offset    = ($pagina - 1) * $porPagina;

        $profesionales = $this->usuariosModel->getServiciosAprobados($rubro, $busqueda, $porPagina, $offset);
        $total         = $this->usuariosModel->contarServiciosAprobados($rubro, $busqueda);
        $totalPaginas  = max(1, (int) ceil($total / $porPagina));
        $rubros        = $this->usuariosModel->getCategorias();

        foreach ($profesionales as $p) {
            $p->estrellas = $this->renderEstrellas($p->promedio_puntuacion);
        }

        $this->view->showCatalogo($profesionales, $rubros, $rubro, $busqueda, $pagina, $totalPaginas);
    }

    // ── PERFIL DEL PROFESIONAL ────────────────────────────────────────────────

    function verProfesional($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $profesional = $this->usuariosModel->getProfesionalConPromedio($id);
        $resenas     = $this->resenasModel->getResenasByProfesional($id);
        $servicios   = $this->serviciosModel->getServiciosAprobadosByPrestador($id);

        if ($profesional) {
            $profesional->estrellas = $this->renderEstrellas($profesional->promedio_puntuacion);
        }
        foreach ($resenas as $r) {
            $r->estrellas = $this->renderEstrellas($r->puntuacion);
        }

        $yaReseno = false;
        if (isset($_SESSION['readyLogged']) && $_SESSION['rol'] === 'cliente') {
            $yaReseno = $this->resenasModel->yaReseno($id, $_SESSION['id']);
        }

        $this->view->showProfesional($profesional, $resenas, $yaReseno, $servicios);
    }

    // ── RESEÑAS ───────────────────────────────────────────────────────────────

    function dejarResena($profesionalId) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        if ($_SESSION['rol'] !== 'cliente') {
            $this->view->redirectCatalogo();
            return;
        }

        $puntuacion = (int) ($_REQUEST['puntuacion'] ?? 0);
        $comentario = trim($_REQUEST['comentario']   ?? '');
        $clienteId  = $_SESSION['id'];

        if ($puntuacion < 1 || $puntuacion > 5) {
            header("Location: " . BASE_URL . "verProfesional/" . $profesionalId . "?error=Puntuación inválida");
            exit();
        }

        if ($this->resenasModel->yaReseno($profesionalId, $clienteId)) {
            header("Location: " . BASE_URL . "verProfesional/" . $profesionalId . "?error=Ya dejaste una reseña");
            exit();
        }

        $exito = $this->resenasModel->insertResena($profesionalId, $clienteId, $puntuacion, $comentario);

        if ($exito) {
            header("Location: " . BASE_URL . "verProfesional/" . $profesionalId . "?exito=Reseña publicada con éxito");
        } else {
            header("Location: " . BASE_URL . "verProfesional/" . $profesionalId . "?error=Este profesional aún no tiene servicios publicados para evaluar.");
        }
        exit();
    }

    // ── MI PERFIL ─────────────────────────────────────────────────────────────

    function miPerfil() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        $usuario = $this->usuariosModel->getUsuario($_SESSION['id']);
        $this->view->showMiPerfil($usuario);
    }

    function guardarMiPerfil() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        $id       = $_SESSION['id'];
        $nombre   = trim($_REQUEST['nombre']   ?? '');
        $apellido = trim($_REQUEST['apellido'] ?? '');
        $telefono = trim($_REQUEST['telefono'] ?? '');

        if (empty($nombre) || empty($apellido)) {
            $usuario = $this->usuariosModel->getUsuario($id);
            $this->view->showMiPerfil($usuario, 'El nombre y el apellido son obligatorios.');
            return;
        }

        $this->usuariosModel->updatePerfilPropio($id, $nombre, $apellido, $telefono);

        // Mantenemos el nombre de sesión sincronizado con lo que se ve en la navbar
        $_SESSION['nombre'] = $nombre . ' ' . $apellido;

        $usuario = $this->usuariosModel->getUsuario($id);
        $this->view->showMiPerfil($usuario, '', 'Tus datos se guardaron correctamente.');
    }

    // ── HELPER ────────────────────────────────────────────────────────────────

    private function renderEstrellas($promedio) {
        if (!$promedio) return '';
        $llenas = round($promedio);
        $texto  = '';
        for ($i = 1; $i <= 5; $i++) {
            $texto .= ($i <= $llenas) ? '★' : '☆';
        }
        return $texto;
    }
}
