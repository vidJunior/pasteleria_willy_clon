<?php
class Order extends Model {
    // Registrar pedido con transacción
    public function create($data, $items) {
        try {
            $this->db->beginTransaction();

            $codigo = 'PED-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            $stmt = $this->db->prepare("INSERT INTO pedidos (codigo_pedido, nombre_cliente, apellidos_cliente, telefono, correo, fecha_entrega, total, observaciones) 
                                        VALUES (:codigo_pedido, :nombre, :apellidos, :telefono, :correo, :fecha_entrega, :total, :observaciones)");
            $stmt->execute([
                'codigo_pedido' => $codigo,
                'nombre' => $data['nombre_cliente'],
                'apellidos' => $data['apellidos_cliente'],
                'telefono' => $data['telefono'],
                'correo' => $data['correo'],
                'fecha_entrega' => $data['fecha_entrega'],
                'total' => $data['total'],
                'observaciones' => $data['observaciones'] ?? null
            ]);

            $pedidoId = $this->db->lastInsertId();

            $stmtDetail = $this->db->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) 
                                              VALUES (:pedido_id, :producto_id, :cantidad, :precio_unitario)");
            foreach ($items as $item) {
                $stmtDetail->execute([
                    'pedido_id' => $pedidoId,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario']
                ]);
            }

            $this->db->commit();
            return $codigo;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw new Exception("Error al procesar el pedido en base de datos: " . $e->getMessage());
        }
    }

    // Obtener pedidos con filtros
    public function getAll($filters = []) {
        $sql = "SELECT * FROM pedidos WHERE 1=1";
        $params = [];

        if (!empty($filters['estado'])) {
            $sql .= " AND estado = :estado";
            $params['estado'] = $filters['estado'];
        }

        $sql .= " ORDER BY creado_en DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Obtener por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pedidos WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Obtener por código
    public function getByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM pedidos WHERE codigo_pedido = :code LIMIT 1");
        $stmt->execute(['code' => $code]);
        return $stmt->fetch();
    }

    // Obtener items del pedido
    public function getItems($orderId) {
        $stmt = $this->db->prepare("SELECT d.*, p.nombre as producto_nombre, p.imagen as producto_imagen 
                                     FROM detalle_pedidos d 
                                     INNER JOIN productos p ON d.producto_id = p.id 
                                     WHERE d.pedido_id = :pedido_id");
        $stmt->execute(['pedido_id' => $orderId]);
        return $stmt->fetchAll();
    }

    // Actualizar estado del pedido
    public function updateStatus($id, $status) {
        $allowed = ['Pendiente', 'Confirmado', 'En Produccion', 'Listo', 'Entregado', 'Cancelado'];
        if (!in_array($status, $allowed)) {
            throw new Exception("Estado de pedido no válido.");
        }

        $stmt = $this->db->prepare("UPDATE pedidos SET estado = :estado WHERE id = :id");
        return $stmt->execute(['estado' => $status, 'id' => $id]);
    }

    // Estadísticas para dashboard
    public function getStats() {
        $stats = [];
        $stats['total'] = $this->db->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
        $stats['pendientes'] = $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'Pendiente'")->fetchColumn();
        $stats['entregados'] = $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'Entregado'")->fetchColumn();
        $stats['activos'] = $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado IN ('Confirmado', 'En Produccion', 'Listo')")->fetchColumn();
        $stats['ingresos'] = $this->db->query("SELECT SUM(total) FROM pedidos WHERE estado != 'Cancelado'")->fetchColumn() ?? 0;
        return $stats;
    }

    // Obtener ventas mensuales del año en curso
    public function getVentasMensuales() {
        $sql = "SELECT MONTH(creado_en) as mes, SUM(total) as total 
                FROM pedidos 
                WHERE estado != 'Cancelado' AND YEAR(creado_en) = YEAR(CURRENT_DATE())
                GROUP BY MONTH(creado_en) 
                ORDER BY mes ASC";
        return $this->db->query($sql)->fetchAll();
    }
}
