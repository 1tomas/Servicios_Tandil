<?php
// App/Model/usuariosModel.php

class usuariosModel {

    private $db;

    function __construct() {
        $this->db = getConexionDB();
    }

    // ── USUARIOS: LISTADO Y DETALLE ───────────────────────────────────────────

    function getUsuarios() {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE rol != "admin" ORDER BY creado_en DESC');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function getUsuariosByRol($rol) {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE rol = ? ORDER BY creado_en DESC');
        $query->execute([$rol]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function getUsuariosPendientes() {
        $query = $this->db->prepare('
            SELECT * FROM usuarios
            WHERE documento_validado = 0 AND rol != "admin" AND activo = 1
            ORDER BY creado_en ASC
        ');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function getUsuario($id) {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    function getUsuarioByEmail($email) {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE email = ? AND activo = 1 LIMIT 1');
        $query->execute([$email]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ── USUARIOS: VALIDACIONES ────────────────────────────────────────────────

    function existeDni($dni, $excluirId = 0) {
        $query = $this->db->prepare('SELECT 1 FROM usuarios WHERE dni = ? AND id != ? LIMIT 1');
        $query->execute([$dni, $excluirId]);
        return (bool) $query->fetchColumn();
    }

    function existeEmail($email, $excluirId = 0) {
        $query = $this->db->prepare('SELECT 1 FROM usuarios WHERE email = ? AND id != ? LIMIT 1');
        $query->execute([$email, $excluirId]);
        return (bool) $query->fetchColumn();
    }

    // ── RATE LIMITING DE LOGIN ──────────────────────────────────────────────
    // Máximo 5 intentos fallidos cada 15 minutos, por email.
    const LOGIN_MAX_INTENTOS  = 5;
    const LOGIN_VENTANA_MIN   = 15;

    function contarIntentosFallidos($email) {
        $query = $this->db->prepare('
            SELECT COUNT(*) FROM intentos_login
            WHERE email = ? AND intentado_en > (NOW() - INTERVAL ' . self::LOGIN_VENTANA_MIN . ' MINUTE)
        ');
        $query->execute([$email]);
        return (int) $query->fetchColumn();
    }

    function registrarIntentoFallido($email) {
        $query = $this->db->prepare('INSERT INTO intentos_login (email) VALUES (?)');
        $query->execute([$email]);
    }

    function limpiarIntentosFallidos($email) {
        $query = $this->db->prepare('DELETE FROM intentos_login WHERE email = ?');
        $query->execute([$email]);
    }

    // Minutos que faltan hasta poder reintentar (para el mensaje al usuario)
    function minutosHastaProximoIntento($email) {
        $query = $this->db->prepare('
            SELECT MAX(intentado_en) FROM intentos_login WHERE email = ?
        ');
        $query->execute([$email]);
        $ultimo = $query->fetchColumn();
        if (!$ultimo) return 0;

        $segundosPasados = time() - strtotime($ultimo);
        $segundosVentana  = self::LOGIN_VENTANA_MIN * 60;
        $restante = $segundosVentana - $segundosPasados;

        return $restante > 0 ? (int) ceil($restante / 60) : 0;
    }

    // ── USUARIOS: CREACIÓN Y EDICIÓN ──────────────────────────────────────────

    function insertUsuario($nombre, $apellido, $dni, $email, $passwordHash, $rol, $telefono = null) {
        $query = $this->db->prepare('
            INSERT INTO usuarios (nombre, apellido, dni, email, password_hash, rol, telefono)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        $query->execute([$nombre, $apellido, $dni, $email, $passwordHash, $rol, $telefono]);
        return $this->db->lastInsertId();
    }

    function updateUsuario($nombre, $apellido, $dni, $email, $rol, $id) {
        $query = $this->db->prepare('
            UPDATE usuarios SET nombre=?, apellido=?, dni=?, email=?, rol=?
            WHERE id=?
        ');
        $query->execute([$nombre, $apellido, $dni, $email, $rol, $id]);
    }

    // Auto-edición del propio usuario: nunca toca rol ni dni para evitar escalación de privilegios
    function updatePerfilPropio($id, $nombre, $apellido, $telefono) {
        $query = $this->db->prepare('
            UPDATE usuarios SET nombre=?, apellido=?, telefono=?
            WHERE id=?
        ');
        $query->execute([$nombre, $apellido, $telefono, $id]);
    }

    // ── USUARIOS: ESTADO Y ELIMINACIÓN ───────────────────────────────────────

    function toggleActivo($id, $activo) {
        $query = $this->db->prepare('UPDATE usuarios SET activo=? WHERE id=?');
        $query->execute([$activo, $id]);
    }

    function eliminarUsuario($id) {
        $archivos = $this->getArchivosUsuario($id);
        $this->borrarArchivosFisicos($archivos);
        $this->db->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
    }

    // ── DOCUMENTOS DE IDENTIDAD ───────────────────────────────────────────────

    function updateFotoDni($ruta, $id) {
        $query = $this->db->prepare('UPDATE usuarios SET ruta_foto_dni_frente = ? WHERE id = ?');
        $query->execute([$ruta, $id]);
    }

    function validarDocumento($id) {
        $query = $this->db->prepare('UPDATE usuarios SET documento_validado = 1, motivo_rechazo = NULL WHERE id = ?');
        $query->execute([$id]);
    }

    // Ya no borra la cuenta: guarda el motivo, limpia los documentos (para que
    // el prestador vuelva a subirlos) y lo deja en estado pendiente de nuevo.
    function rechazarDocumento($id, $motivo) {
        $archivos = $this->getArchivosUsuario($id);
        $this->borrarArchivosFisicos($archivos, soloDocs: true); // conserva la foto de perfil

        $query = $this->db->prepare('
            UPDATE usuarios
            SET ruta_foto_dni_frente = NULL,
                ruta_foto_dni_dorso  = NULL,
                ruta_foto_selfie     = NULL,
                ruta_comprobante     = NULL,
                documento_validado   = 0,
                motivo_rechazo       = ?
            WHERE id = ?
        ');
        $query->execute([$motivo, $id]);
    }

    // COALESCE: si alguno de los 4 archivos no se reenvió (llega null), se
    // conserva el que ya estaba guardado en vez de borrarlo.
    function updateDocumentosProfesional($id, $frente, $dorso, $selfie, $comprobante) {
        $query = $this->db->prepare('
            UPDATE usuarios
            SET ruta_foto_dni_frente = COALESCE(?, ruta_foto_dni_frente),
                ruta_foto_dni_dorso  = COALESCE(?, ruta_foto_dni_dorso),
                ruta_foto_selfie     = COALESCE(?, ruta_foto_selfie),
                ruta_comprobante     = COALESCE(?, ruta_comprobante),
                motivo_rechazo       = NULL
            WHERE id = ?
        ');
        $query->execute([$frente ?: null, $dorso ?: null, $selfie ?: null, $comprobante ?: null, $id]);
    }

    // ── PERFIL DEL PROFESIONAL ────────────────────────────────────────────────

    function updateFotoPerfil($id, $ruta) {
        $query = $this->db->prepare('UPDATE usuarios SET foto_perfil = ? WHERE id = ?');
        $query->execute([$ruta, $id]);
    }

    function updatePerfilProfesional($id, $whatsapp, $telefono, $acepta_resenas) {
        $query = $this->db->prepare('
            UPDATE usuarios
            SET whatsapp = ?, telefono = ?, acepta_resenas = ?
            WHERE id = ?
        ');
        $query->execute([$whatsapp, $telefono, $acepta_resenas, $id]);
    }

    function getProfesionalConPromedio($prestador_id) {
        $sql = "SELECT u.id, u.nombre, u.apellido, u.email, u.creado_en,
                       u.foto_perfil, u.whatsapp, u.telefono, u.acepta_resenas,
                       COALESCE(AVG(r.puntuacion), 0) AS promedio_puntuacion,
                       COUNT(r.id) AS cantidad_resenas
                FROM usuarios u
                LEFT JOIN servicios s ON u.id = s.prestador_id
                LEFT JOIN contrataciones c ON s.id = c.servicio_id
                LEFT JOIN resenas r ON c.id = r.contratacion_id
                WHERE u.id = ?
                  AND u.rol = 'prestador'
                  AND u.activo = 1
                GROUP BY u.id";

        $query = $this->db->prepare($sql);
        $query->execute([$prestador_id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ── CATÁLOGO Y ESTADÍSTICAS ───────────────────────────────────────────────

    function getServiciosAprobados($categoria = null, $busqueda = null, $limit = 12, $offset = 0) {
        $sql = "SELECT s.id AS servicio_id, s.titulo, s.descripcion, s.categoria, s.precio,
                       u.id AS profesional_id, u.nombre, u.apellido, u.foto_perfil,
                       COALESCE(AVG(r.puntuacion), 0) AS promedio_puntuacion,
                       COUNT(r.id) AS cantidad_resenas
                FROM servicios s
                INNER JOIN usuarios u ON s.prestador_id = u.id
                LEFT JOIN contrataciones c ON s.id = c.servicio_id
                LEFT JOIN resenas r ON c.id = r.contratacion_id
                WHERE s.estado = 'aprobado'
                  AND u.activo = 1
                  AND u.documento_validado = 1";

        $params = [];
        if (!empty($categoria)) {
            $sql    .= " AND s.categoria = ?";
            $params[] = $categoria;
        }
        if (!empty($busqueda)) {
            $sql .= " AND (s.titulo LIKE ? OR s.descripcion LIKE ? OR u.nombre LIKE ? OR u.apellido LIKE ?)";
            $like = '%' . $busqueda . '%';
            array_push($params, $like, $like, $like, $like);
        }

        $sql .= " GROUP BY s.id ORDER BY s.creado_en DESC LIMIT " . (int) $limit . " OFFSET " . (int) $offset;

        $query = $this->db->prepare($sql);
        $query->execute($params);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function contarServiciosAprobados($categoria = null, $busqueda = null) {
        $sql = "SELECT COUNT(DISTINCT s.id)
                FROM servicios s
                INNER JOIN usuarios u ON s.prestador_id = u.id
                WHERE s.estado = 'aprobado'
                  AND u.activo = 1
                  AND u.documento_validado = 1";

        $params = [];
        if (!empty($categoria)) {
            $sql    .= " AND s.categoria = ?";
            $params[] = $categoria;
        }
        if (!empty($busqueda)) {
            $sql .= " AND (s.titulo LIKE ? OR s.descripcion LIKE ? OR u.nombre LIKE ? OR u.apellido LIKE ?)";
            $like = '%' . $busqueda . '%';
            array_push($params, $like, $like, $like, $like);
        }

        $query = $this->db->prepare($sql);
        $query->execute($params);
        return (int) $query->fetchColumn();
    }

    // Devuelve objetos con ->categoria (para selectores en vistas)
    function getCategorias() {
        $query = $this->db->prepare('SELECT nombre AS categoria FROM categorias ORDER BY nombre ASC');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function contarEstados() {
        $query = $this->db->prepare('
            SELECT COUNT(*) AS total,
                   SUM(documento_validado=1 AND activo=1 AND rol!="admin") AS validados,
                   SUM(documento_validado=0 AND activo=1 AND rol!="admin") AS pendientes,
                   SUM(activo=0) AS inactivos
            FROM usuarios
        ');
        $query->execute();
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ── HELPERS PRIVADOS ──────────────────────────────────────────────────────

    private function getArchivosUsuario($id) {
        $sql = "SELECT ruta_foto_dni_frente, ruta_foto_dni_dorso, ruta_foto_selfie, ruta_comprobante, foto_perfil
                FROM usuarios WHERE id = ?";
        $query = $this->db->prepare($sql);
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    private function borrarArchivosFisicos($archivos, $soloDocs = false) {
        if (!$archivos) return;

        $rutas = [
            $archivos->ruta_foto_dni_frente,
            $archivos->ruta_foto_dni_dorso,
            $archivos->ruta_foto_selfie,
            $archivos->ruta_comprobante,
        ];
        if (!$soloDocs) {
            $rutas[] = $archivos->foto_perfil;
        }

        foreach ($rutas as $archivo) {
            if (!empty($archivo)) {
                $rutaFisica = './Public/uploads/docs/' . $archivo;
                if (file_exists($rutaFisica)) unlink($rutaFisica);
            }
        }
    }
}
