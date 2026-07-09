<?php
class Contact extends Model {
    // Guardar mensaje de contacto
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO contactos (nombre, correo, mensaje) VALUES (:nombre, :correo, :mensaje)");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'correo' => $data['correo'],
            'mensaje' => $data['mensaje']
        ]);
    }

    // Obtener todos los mensajes
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM contactos ORDER BY creado_en DESC");
        return $stmt->fetchAll();
    }

    // Marcar como leído
    public function markAsRead($id) {
        $stmt = $this->db->prepare("UPDATE contactos SET leido = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Obtener total de mensajes no leídos
    public function getUnreadCount() {
        return $this->db->query("SELECT COUNT(*) FROM contactos WHERE leido = 0")->fetchColumn();
    }
}
