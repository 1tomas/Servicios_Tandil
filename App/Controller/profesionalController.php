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
        $categorias          = $this->serviciosModel->getCategorias();
        $mensajeExito        = $_GET['exito'] ?? null;
        $mensajeError        = $_GET['error'] ?? null;

        $this->view->showPanel($profesional, $serviciosPropuestos, $mensajeExito, $mensajeError, $categorias);
    }

    // ── PERFIL PÚBLICO ────────────────────────────────────────────────────────

    function guardarPerfil() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        $id             = $_SESSION['id'];
        $whatsapp       = trim($_REQUEST['whatsapp']     ?? '');
        $telefono       = trim($_REQUEST['telefono']     ?? '');
        $acepta_resenas = isset($_REQUEST['acepta_resenas']) ? 1 : 0;

        $this->usuariosModel->updatePerfilProfesional($id, $whatsapp, $telefono, $acepta_resenas);

        $errores = [];
        if (!empty($_FILES['foto_perfil']['tmp_name'])) {
            $ruta = $this->procesarSubida($_FILES['foto_perfil'], 'perfil_' . $id, $errores);
            if ($ruta) {
                $this->usuariosModel->updateFotoPerfil($id, $ruta);
            }
        }

        $mensaje = $errores ? '' : 'Perfil actualizado correctamente.';

        $this->view->redirectPanel($mensaje, implode(' ', $errores));
    }

    // ── DOCUMENTOS DE IDENTIDAD ───────────────────────────────────────────────

    function subirDocumentos() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->authHelper->checkLoggedIn();

        $id = $_SESSION['id'];

        $errores = [];

        $frente      = $this->procesarSubida($_FILES['dni_frente']  ?? [], 'frente_'      . $id, $errores);
        $dorso       = $this->procesarSubida($_FILES['dni_dorso']   ?? [], 'dorso_'       . $id, $errores);
        $selfie      = $this->procesarSubida($_FILES['selfie']      ?? [], 'selfie_'      . $id, $errores);
        $comprobante = $this->procesarSubida($_FILES['comprobante'] ?? [], 'comprobante_' . $id, $errores);

        $this->usuariosModel->updateDocumentosProfesional($id, $frente, $dorso, $selfie, $comprobante);

        $mensaje = $errores ? '' : 'Documentos actualizados correctamente.';
        $this->view->redirectPanel($mensaje, implode(' ', $errores));
    }

    // ── HELPERS: SUBIDA Y OPTIMIZACIÓN DE IMÁGENES ───────────────────────────

    private const ETIQUETAS_DOC = [
        'frente_'      => 'DNI (frente)',
        'dorso_'       => 'DNI (dorso)',
        'selfie_'      => 'Selfie',
        'comprobante_' => 'Comprobante',
        'perfil_'      => 'Foto de perfil',
    ];

    private const TAMANIO_MAX_BYTES = 5 * 1024 * 1024; // 5 MB por archivo, antes de comprimir
    private const LADO_MAX_PX       = 1600;             // ningún archivo guardado supera este ancho/alto
    private const CALIDAD_JPEG      = 78;

    private function etiquetaDeNombreBase($nombreBase) {
        foreach (self::ETIQUETAS_DOC as $prefijo => $etiqueta) {
            if (str_starts_with($nombreBase, $prefijo)) return $etiqueta;
        }
        return 'Archivo';
    }

    private function procesarSubida($file, $nombreBase, array &$errores) {
        if (empty($file['tmp_name'])) return false; // no se adjuntó nada, no es un error

        $etiqueta = $this->etiquetaDeNombreBase($nombreBase);

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $errores[] = "$etiqueta: error al subir el archivo.";
            return false;
        }

        if ($file['size'] > self::TAMANIO_MAX_BYTES) {
            $errores[] = "$etiqueta: el archivo pesa más de 5 MB.";
            return false;
        }

        // No confiamos en $file['type'] (lo manda el navegador y se puede falsificar):
        // getimagesize() lee el contenido real del archivo.
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            $errores[] = "$etiqueta: el archivo no es una imagen válida.";
            return false;
        }

        $tiposPermitidos = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
        if (!in_array($info[2], $tiposPermitidos, true)) {
            $errores[] = "$etiqueta: formato no permitido (solo JPG, PNG o WEBP).";
            return false;
        }

        if (!is_dir('./Public/uploads/docs/')) {
            mkdir('./Public/uploads/docs/', 0755, true);
        }

        $nombre  = $nombreBase . '_' . time() . '.jpg';
        $destino = './Public/uploads/docs/' . $nombre;

        if (!$this->guardarOptimizada($file['tmp_name'], $info, $destino)) {
            $errores[] = "$etiqueta: no se pudo procesar la imagen.";
            return false;
        }

        return $nombre;
    }

    // Redimensiona (si hace falta) y re-comprime como JPEG para no acumular archivos pesados.
    private function guardarOptimizada($origen, $info, $destino) {
        [$ancho, $alto, $tipo] = $info;

        switch ($tipo) {
            case IMAGETYPE_JPEG: $imagen = @imagecreatefromjpeg($origen); break;
            case IMAGETYPE_PNG:  $imagen = @imagecreatefrompng($origen);  break;
            case IMAGETYPE_WEBP: $imagen = @imagecreatefromwebp($origen); break;
            default: return false;
        }
        if (!$imagen) return false;

        $escala     = min(1, self::LADO_MAX_PX / max($ancho, $alto));
        $anchoFinal = max(1, (int) round($ancho * $escala));
        $altoFinal  = max(1, (int) round($alto  * $escala));

        $destinoImg = imagecreatetruecolor($anchoFinal, $altoFinal);
        // Fondo blanco por si el original tenía transparencia (el JPEG de salida no soporta canal alfa)
        $blanco = imagecolorallocate($destinoImg, 255, 255, 255);
        imagefill($destinoImg, 0, 0, $blanco);
        imagecopyresampled($destinoImg, $imagen, 0, 0, 0, 0, $anchoFinal, $altoFinal, $ancho, $alto);

        $resultado = imagejpeg($destinoImg, $destino, self::CALIDAD_JPEG);

        imagedestroy($imagen);
        imagedestroy($destinoImg);

        return $resultado;
    }
}
