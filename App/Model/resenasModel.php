<?php
// App/Model/resenasModel.php

class resenasModel {

    private $db;

    function __construct() {
        $this->db = getConexionDB();
    }

    // ── RESEÑAS: LISTADO Y CONSULTA ───────────────────────────────────────────

    function getResenasByProfesional($profesional_id) {
        $sql = "SELECT r.id, r.puntuacion, r.comentario, r.creado_en,
                       u.nombre AS cliente_nombre, u.apellido AS cliente_apellido
                FROM resenas r
                INNER JOIN contrataciones c ON r.contratacion_id = c.id
                INNER JOIN servicios s ON c.servicio_id = s.id
                INNER JOIN usuarios u ON c.cliente_id = u.id
                WHERE s.prestador_id = ?
                ORDER BY r.creado_en DESC";

        $query = $this->db->prepare($sql);
        $query->execute([$profesional_id]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // Verifica si el cliente ya dejó reseña para este profesional
    function yaReseno($profesional_id, $cliente_id) {
        $sql = "SELECT 1
                FROM resenas r
                INNER JOIN contrataciones c ON r.contratacion_id = c.id
                INNER JOIN servicios s ON c.servicio_id = s.id
                WHERE s.prestador_id = ? AND c.cliente_id = ?
                LIMIT 1";

        $q = $this->db->prepare($sql);
        $q->execute([$profesional_id, $cliente_id]);
        return (bool) $q->fetchColumn();
    }

    // ── RESEÑAS: CREACIÓN Y ELIMINACIÓN ───────────────────────────────────────

    function insertResena($profesional_id, $cliente_id, $puntuacion, $comentario) {
        // 1. Buscamos la contratación más reciente entre este cliente y este profesional
        $sqlBusqueda = "SELECT c.id
                        FROM contrataciones c
                        INNER JOIN servicios s ON c.servicio_id = s.id
                        WHERE s.prestador_id = ? AND c.cliente_id = ?
                        ORDER BY c.creado_en DESC
                        LIMIT 1";

        $qBusqueda = $this->db->prepare($sqlBusqueda);
        $qBusqueda->execute([$profesional_id, $cliente_id]);
        $contratacion_id = $qBusqueda->fetchColumn();

        // 2. Si NO hay contratación, la creamos automáticamente
        if (!$contratacion_id) {
            $sqlServicio = "SELECT id FROM servicios WHERE prestador_id = ? AND estado = 'aprobado' LIMIT 1";
            $qServicio = $this->db->prepare($sqlServicio);
            $qServicio->execute([$profesional_id]);
            $servicio_id = $qServicio->fetchColumn();

            // Si el profesional no tiene ningún servicio aprobado, es imposible dejarle una reseña
            if (!$servicio_id) {
                return false;
            }

            $sqlInsertContrato = "INSERT INTO contrataciones (servicio_id, cliente_id, estado) VALUES (?, ?, 'finalizada')";
            $qInsertContrato = $this->db->prepare($sqlInsertContrato);
            $qInsertContrato->execute([$servicio_id, $cliente_id]);

            $contratacion_id = $this->db->lastInsertId();
        }

        // 3. Guardamos la reseña atada a esa contratación
        if ($contratacion_id) {
            $sqlInsert = "INSERT INTO resenas (contratacion_id, puntuacion, comentario) VALUES (?, ?, ?)";
            $qInsert = $this->db->prepare($sqlInsert);
            $qInsert->execute([$contratacion_id, $puntuacion, $comentario]);
            return true;
        }

        return false;
    }

    function deleteResena($id) {
        $q = $this->db->prepare('DELETE FROM resenas WHERE id = ?');
        $q->execute([$id]);
    }
}
