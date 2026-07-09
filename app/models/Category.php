<?php
class Category extends Model {
    // Obtener todas las categorías
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM categorias ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    // Obtener por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Obtener por slug
    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    // Crear categoría
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre, descripcion, slug, imagen) VALUES (:nombre, :descripcion, :slug, :imagen)");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'slug' => $data['slug'],
            'imagen' => $data['imagen'] ?? null
        ]);
    }

    // Actualizar categoría
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = :nombre, descripcion = :descripcion, slug = :slug, imagen = :imagen WHERE id = :id");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'slug' => $data['slug'],
            'imagen' => $data['imagen'] ?? null,
            'id' => $id
        ]);
    }

    // Eliminar categoría
    public function delete($id) {
        $check = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = :id");
        $check->execute(['id' => $id]);
        if ($check->fetchColumn() > 0) {
            throw new Exception("No se puede eliminar la categoría porque tiene productos asociados.");
        }

        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
