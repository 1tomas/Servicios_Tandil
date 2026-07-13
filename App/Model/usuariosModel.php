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

    // ── USUARIOS: CREACIÓN Y EDICIÓN ──────────────────────────────────────────

    function insertUsuario($nombre, $apellido, $dni, $email, $passwordHash, $rol) {
        $query = $this->db->prepare('
            INSERT INTO usuarios (nombre, apellido, dni, email, password_hash, rol)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $query->execute([$nombre, $apellido, $dni, $email, $passwordHash, $rol]);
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
        $query = $this->db->prepare('UPDATE usuarios SET documento_validado=1 WHERE id=?');
        $query->execute([$id]);
    }

    function rechazarDocumento($id) {
        $archivos = $this->getArchivosUsuario($id);
        $this->borrarArchivosFisicos($archivos);
        $this->db->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
    }

    function updateDocumentosProfesional($id, $frente, $dorso, $selfie, $comprobante) {
        $query = $this->db->prepare('
            UPDATE usuarios
            SET ruta_foto_dni_frente = ?, ruta_foto_dni_dorso = ?, ruta_foto_selfie = ?, ruta_comprobante = ?
            WHERE id = ?
        ');
        $query->execute([$frente, $dorso, $selfie, $comprobante, $id]);
    }

    // ── PERFIL DEL PROFESIONAL ────────────────────────────────────────────────

    function updateFotoPerfil($id, $ruta) {
        $query = $this->db->prepare('UPDATE usuarios SET foto_perfil = ? WHERE id = ?');
        $query->execute([$ruta, $id]);
    }

    function updatePerfilProfesional($id, $rubro, $descripcion, $whatsapp, $telefono, $acepta_resenas) {
        $rubroAnterior = trim((string) $this->getRubroActual($id));
        $rubroNuevo    = trim((string) $rubro);
        $cambioRubro   = ($rubroAnterior !== '') && ($rubroAnterior !== $rubroNuevo);

        $query = $this->db->prepare('
            UPDATE usuarios
            SET rubro = ?, descripcion_servicio = ?, whatsapp = ?, telefono = ?, acepta_resenas = ?,
                perfil_pendiente = perfil_pendiente OR ?
            WHERE id = ?
        ');
        $query->execute([$rubro, $descripcion, $whatsapp, $telefono, $acepta_resenas, $cambioRubro ? 1 : 0, $id]);

        return $cambioRubro;
    }

    function getProfesionalConPromedio($prestador_id) {
        $sql = "SELECT u.id, u.nombre, u.apellido, u.email, u.creado_en,
                       u.foto_perfil, u.rubro, u.descripcion_servicio,
                       u.whatsapp, u.telefono, u.acepta_resenas,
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

    // ── MODERACIÓN DE PERFILES ────────────────────────────────────────────────

    function getPerfilesPendientes() {
        $query = $this->db->prepare('
            SELECT * FROM usuarios
            WHERE perfil_pendiente = 1 AND rol = "prestador" AND activo = 1
            ORDER BY creado_en ASC
        ');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function aprobarPerfil($id) {
        $query = $this->db->prepare('UPDATE usuarios SET perfil_pendiente = 0 WHERE id = ?');
        $query->execute([$id]);
    }

    // ── CATÁLOGO Y ESTADÍSTICAS ───────────────────────────────────────────────

    function getServiciosAprobados($categoria = null) {
        $sql = "SELECT s.id AS servicio_id, s.titulo, s.descripcion, s.categoria, s.precio,
                       u.id AS profesional_id, u.nombre, u.apellido, u.foto_perfil,
                       u.descripcion_servicio,
                       COALESCE(AVG(r.puntuacion), 0) AS promedio_puntuacion,
                       COUNT(r.id) AS cantidad_resenas
                FROM servicios s
                INNER JOIN usuarios u ON s.prestador_id = u.id
                LEFT JOIN contrataciones c ON s.id = c.servicio_id
                LEFT JOIN resenas r ON c.id = r.contratacion_id
                WHERE s.estado = 'aprobado'
                  AND u.activo = 1
                  AND u.documento_validado = 1
                  AND u.perfil_pendiente = 0";

        $params = [];
        if (!empty($categoria)) {
            $sql    .= " AND s.categoria = ?";
            $params[] = $categoria;
        }

        $sql .= " GROUP BY s.id ORDER BY s.creado_en DESC";

        $query = $this->db->prepare($sql);
        $query->execute($params);
        return $query->fetchAll(PDO::FETCH_OBJ);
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

    private function getRubroActual($id) {
        $query = $this->db->prepare('SELECT rubro FROM usuarios WHERE id = ?');
        $query->execute([$id]);
        $valor = $query->fetchColumn();
        return $valor === false ? null : $valor;
    }

    private function getArchivosUsuario($id) {
        $sql = "SELECT ruta_foto_dni_frente, ruta_foto_dni_dorso, ruta_foto_selfie, ruta_comprobante, foto_perfil
                FROM usuarios WHERE id = ?";
        $query = $this->db->prepare($sql);
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    private function borrarArchivosFisicos($archivos) {
        if (!$archivos) return;

        $rutas = [
            $archivos->ruta_foto_dni_frente,
            $archivos->ruta_foto_dni_dorso,
            $archivos->ruta_foto_selfie,
            $archivos->ruta_comprobante,
            $archivos->foto_perfil,
        ];

        foreach ($rutas as $archivo) {
            if (!empty($archivo)) {
                $rutaFisica = './Public/uploads/docs/' . $archivo;
                if (file_exists($rutaFisica)) unlink($rutaFisica);
            }
        }
    }
}
