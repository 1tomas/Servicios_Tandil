<?php
// App/Model/serviciosModel.php

class serviciosModel {

    private $db;

    function __construct() {
        $this->db = getConexionDB();
    }

    // ── SERVICIOS: LISTADO Y DETALLE ──────────────────────────────────────────

    function getServicios() {
        $query = $this->db->prepare('
            SELECT s.*, u.nombre, u.apellido, u.documento_validado
            FROM servicios s
            JOIN usuarios u ON s.prestador_id = u.id
            WHERE s.estado != "eliminado"
            ORDER BY s.creado_en DESC
        ');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function getServicio($id) {
        $query = $this->db->prepare('
            SELECT s.*, u.nombre AS prestador_nombre, u.apellido AS prestador_apellido
            FROM servicios s
            JOIN usuarios u ON s.prestador_id = u.id
            WHERE s.id = ?
        ');
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    function getServiciosByPrestador($prestadorId) {
        $query = $this->db->prepare('
            SELECT * FROM servicios
            WHERE prestador_id = ? AND estado != "eliminado"
            ORDER BY creado_en DESC
        ');
        $query->execute([$prestadorId]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function getServiciosPendientes() {
        $query = $this->db->prepare('
            SELECT s.*, u.nombre, u.apellido, u.email
            FROM servicios s
            JOIN usuarios u ON s.prestador_id = u.id
            WHERE s.estado = "pendiente"
            ORDER BY s.creado_en ASC
        ');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // ── SERVICIOS: CREACIÓN Y EDICIÓN ─────────────────────────────────────────

    function insertServicio($titulo, $descripcion, $categoria, $precio, $prestadorId) {
        $query = $this->db->prepare('
            INSERT INTO servicios (titulo, descripcion, categoria, precio, prestador_id)
            VALUES (?, ?, ?, ?, ?)
        ');
        $query->execute([$titulo, $descripcion, $categoria, $precio, $prestadorId]);
    }

    function crearServicioPendiente($titulo, $descripcion, $categoria, $precio, $prestadorId) {
        $query = $this->db->prepare('
            INSERT INTO servicios (titulo, descripcion, categoria, precio, prestador_id, estado)
            VALUES (?, ?, ?, ?, ?, "pendiente")
        ');
        $query->execute([$titulo, $descripcion, $categoria, $precio, $prestadorId]);
    }

    function updateServicio($titulo, $descripcion, $categoria, $precio, $estado, $id) {
        $query = $this->db->prepare('
            UPDATE servicios SET titulo=?, descripcion=?, categoria=?, precio=?, estado=?
            WHERE id=?
        ');
        $query->execute([$titulo, $descripcion, $categoria, $precio, $estado, $id]);
    }

    function deleteServicio($id) {
        $query = $this->db->prepare('UPDATE servicios SET estado="eliminado" WHERE id=?');
        $query->execute([$id]);
    }

    // ── SERVICIOS: MODERACIÓN ─────────────────────────────────────────────────

    function aprobarServicio($id) {
        $queryCat = $this->db->prepare('SELECT categoria FROM servicios WHERE id = ?');
        $queryCat->execute([$id]);
        $categoriaStr = $queryCat->fetchColumn();

        if (!empty($categoriaStr)) {
            $insertCat = $this->db->prepare('INSERT IGNORE INTO categorias (nombre) VALUES (?)');
            $insertCat->execute([$categoriaStr]);
        }

        $query = $this->db->prepare('UPDATE servicios SET estado = "aprobado", motivo_rechazo = NULL WHERE id = ?');
        $query->execute([$id]);
    }

    function rechazarServicio($id, $motivo) {
        $query = $this->db->prepare('UPDATE servicios SET estado = "rechazado", motivo_rechazo = ? WHERE id = ?');
        $query->execute([$motivo, $id]);
    }

    // ── SERVICIOS: ESTADÍSTICAS ───────────────────────────────────────────────

    function contarEstados() {
        $query = $this->db->prepare('
            SELECT COUNT(*) AS total,
                   SUM(estado="aprobado")  AS activos,
                   SUM(estado="pendiente") AS pendientes,
                   SUM(estado="pausado")   AS pausados
            FROM servicios WHERE estado != "eliminado"
        ');
        $query->execute();
        return $query->fetch(PDO::FETCH_OBJ);
    }

    // ── CATEGORÍAS ────────────────────────────────────────────────────────────

    // Devuelve array simple de strings (para dropdowns)
    function getCategorias() {
        $query = $this->db->prepare('SELECT nombre FROM categorias ORDER BY nombre ASC');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    // Devuelve objetos con ->categoria (compatible con categorias.tpl)
    function getCategoriasComoObjetos() {
        $query = $this->db->prepare('SELECT nombre AS categoria FROM categorias ORDER BY nombre ASC');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function renombrarCategoria($viejo, $nuevo) {
        $q = $this->db->prepare('UPDATE categorias SET nombre = ? WHERE nombre = ?');
        $q->execute([$nuevo, $viejo]);

        $q2 = $this->db->prepare('UPDATE servicios SET categoria = ? WHERE categoria = ?');
        $q2->execute([$nuevo, $viejo]);
    }

    function deleteCategoria($nombre) {
        $q = $this->db->prepare('DELETE FROM categorias WHERE nombre = ?');
        $q->execute([$nombre]);
    }

    function restaurarCategoria($nombre) {
        $q = $this->db->prepare('INSERT IGNORE INTO categorias (nombre) VALUES (?)');
        $q->execute([$nombre]);
    }

    // Rubros que aparecen en servicios aprobados pero ya no están en la tabla categorias
    function getCategoriasHuerfanas() {
        $q = $this->db->prepare("
            SELECT DISTINCT s.categoria
            FROM servicios s
            LEFT JOIN categorias c ON s.categoria = c.nombre
            WHERE s.estado = 'aprobado'
              AND s.categoria IS NOT NULL
              AND s.categoria != ''
              AND c.nombre IS NULL
            ORDER BY s.categoria ASC
        ");
        $q->execute();
        return $q->fetchAll(PDO::FETCH_COLUMN);
    }

    // Servicios aprobados de un prestador puntual (para su página pública)
    function getServiciosAprobadosByPrestador($prestador_id) {
        $query = $this->db->prepare('
            SELECT id, titulo, categoria, descripcion, precio
            FROM servicios
            WHERE prestador_id = ? AND estado = "aprobado"
            ORDER BY creado_en DESC
        ');
        $query->execute([$prestador_id]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }
}
