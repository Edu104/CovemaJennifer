<?php
// /Models/Producto.php
class Producto {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function listar() {
        $stmt = $this->db->prepare("SELECT * FROM productos ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($termino) {
        $query = "SELECT * FROM productos WHERE (codigo LIKE ? OR nombre LIKE ? OR categoria LIKE ?) ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $like = "%$termino%";
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerStockBajo() {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE stock <= stock_minimo");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($data) {
        $sql = "INSERT INTO productos (codigo, nombre, categoria, descripcion, precio, stock, stock_minimo) VALUES (?, ?, ?, ?, ?, ?, ?)";
        return $this->db->prepare($sql)->execute([
            $data['codigo'], $data['nombre'], $data['categoria'], $data['descripcion'], $data['precio'], $data['stock'], $data['stock_minimo']
        ]);
    }

    public function actualizar($id, $data) {
        $sql = "UPDATE productos SET codigo = ?, nombre = ?, categoria = ?, descripcion = ?, precio = ?, stock = ?, stock_minimo = ? WHERE id_producto = ?";
        return $this->db->prepare($sql)->execute([
            $data['codigo'], $data['nombre'], $data['categoria'], $data['descripcion'], $data['precio'], $data['stock'], $data['stock_minimo'], $id
        ]);
    }

    // ELIMINACIÓN FÍSICA
    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0; // Verifica si realmente se borró de la DB
    }
}