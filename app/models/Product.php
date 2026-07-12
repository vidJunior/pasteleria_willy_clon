<?php
class Product extends Model {
    // Obtener productos filtrados y paginados
    public function getAll($filters = []) {
        $sql = "SELECT p.*, c.nombre as categoria_nombre 
                FROM productos p 
                INNER JOIN categorias c ON p.categoria_id = c.id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['categoria_id'])) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $params['categoria_id'] = $filters['categoria_id'];
        }

        if (isset($filters['disponible'])) {
            $sql .= " AND p.disponible = :disponible";
            $params['disponible'] = $filters['disponible'];
        }

        // VULNERABILIDAD SQLi
        if (!empty($filters['search'])) {
            $sql .= " AND (p.nombre LIKE '%" . $filters['search'] . "%' OR p.descripcion LIKE '%" . $filters['search'] . "%')";

            # $sql .= " AND (p.nombre LIKE :search1 OR p.descripcion LIKE :search2)";
            # $params['search1'] = '%' . $filters['search'] . '%';
            # $params['search2'] = '%' . $filters['search'] . '%';
        }


        $sortBy = $filters['sort_by'] ?? 'creado_desc';
        switch ($sortBy) {
            case 'precio_asc':
                $sql .= " ORDER BY p.precio ASC";
                break;
            case 'precio_desc':
                $sql .= " ORDER BY p.precio DESC";
                break;
            case 'nombre_asc':
                $sql .= " ORDER BY p.nombre ASC";
                break;
            case 'nombre_desc':
                $sql .= " ORDER BY p.nombre DESC";
                break;
            case 'visitas_desc':
                $sql .= " ORDER BY p.visitas DESC";
                break;
            case 'creado_desc':
            default:
                $sql .= " ORDER BY p.creado_en DESC";
                break;
        }

        if (isset($filters['limit']) && isset($filters['offset'])) {
            $sql .= " LIMIT " . (int)$filters['limit'] . " OFFSET " . (int)$filters['offset'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Contar total de productos filtrados
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) FROM productos p WHERE 1=1";
        $params = [];

        if (!empty($filters['categoria_id'])) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $params['categoria_id'] = $filters['categoria_id'];
        }

        if (isset($filters['disponible'])) {
            $sql .= " AND p.disponible = :disponible";
            $params['disponible'] = $filters['disponible'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // Obtener por ID
    public function getById($id, $incrementVisits = false) {
        if ($incrementVisits) {
            $update = $this->db->prepare("UPDATE productos SET visitas = visitas + 1 WHERE id = :id");
            $update->execute(['id' => $id]);
        }

        $stmt = $this->db->prepare("SELECT p.*, c.nombre as categoria_nombre FROM productos p 
                                    INNER JOIN categorias c ON p.categoria_id = c.id 
                                    WHERE p.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Obtener destacados
    public function getFeatured($limit = 4) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE disponible = 1 ORDER BY visitas DESC, creado_en DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Crear producto
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO productos (categoria_id, nombre, descripcion, ingredientes, precio, imagen, disponible) 
                                    VALUES (:categoria_id, :nombre, :descripcion, :ingredientes, :precio, :imagen, :disponible)");
        return $stmt->execute([
            'categoria_id' => $data['categoria_id'],
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'ingredientes' => $data['ingredientes'] ?? null,
            'precio' => $data['precio'],
            'imagen' => $data['imagen'] ?? null,
            'disponible' => $data['disponible'] ?? 1
        ]);
    }

    // Actualizar producto
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE productos SET categoria_id = :categoria_id, nombre = :nombre, descripcion = :descripcion, 
                                    ingredientes = :ingredientes, precio = :precio, imagen = :imagen, disponible = :disponible WHERE id = :id");
        return $stmt->execute([
            'categoria_id' => $data['categoria_id'],
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'ingredientes' => $data['ingredientes'] ?? null,
            'precio' => $data['precio'],
            'imagen' => $data['imagen'] ?? null,
            'disponible' => $data['disponible'] ?? 1,
            'id' => $id
        ]);
    }

    // Eliminar producto
    public function delete($id) {
        $check = $this->db->prepare("SELECT COUNT(*) FROM detalle_pedidos WHERE producto_id = :id");
        $check->execute(['id' => $id]);
        if ($check->fetchColumn() > 0) {
            $stmt = $this->db->prepare("UPDATE productos SET disponible = 0 WHERE id = :id");
            return $stmt->execute(['id' => $id]);
        }

        $stmt = $this->db->prepare("DELETE FROM productos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
