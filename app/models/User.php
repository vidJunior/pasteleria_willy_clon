<?php
class User extends Model {
    // Autenticar administrador
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
        $stmt->execute(['correo' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['contrasena'])) {
            $update = $this->db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id");
            $update->execute(['id' => $user['id']]);
            return $user;
        }
        return false;
    }

    // Actualizar contraseña
    public function updatePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE usuarios SET contrasena = :contrasena WHERE id = :id");
        return $stmt->execute(['contrasena' => $hash, 'id' => $id]);
    }
}
