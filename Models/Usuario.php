<?php
// /Models/Usuario.php
class Usuario {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function listar() {
        $stmt = $this->db->prepare("SELECT * FROM usuarios ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($termino) {
        $query = "SELECT * FROM usuarios WHERE (nombre LIKE ? OR usuario LIKE ? OR rol LIKE ?) ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $like = "%$termino%";
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($data) {
        // Encriptar la contraseña
        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nombre, usuario, password, rol, estado) VALUES (?, ?, ?, ?, ?)";
        return $this->db->prepare($sql)->execute([
            $data['nombre'], 
            $data['usuario'], 
            $password_hash, 
            $data['rol'], 
            $data['estado']
        ]);
    }

    public function actualizar($id, $data) {
        // Si se envía una nueva contraseña, la encriptamos
        if (!empty($data['password'])) {
            $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre = ?, usuario = ?, password = ?, rol = ?, estado = ? WHERE id_usuario = ?";
            return $this->db->prepare($sql)->execute([
                $data['nombre'], 
                $data['usuario'], 
                $password_hash, 
                $data['rol'], 
                $data['estado'], 
                $id
            ]);
        } else {
            // Si no se envía contraseña, no la actualizamos
            $sql = "UPDATE usuarios SET nombre = ?, usuario = ?, rol = ?, estado = ? WHERE id_usuario = ?";
            return $this->db->prepare($sql)->execute([
                $data['nombre'], 
                $data['usuario'], 
                $data['rol'], 
                $data['estado'], 
                $id
            ]);
        }
    }

    public function eliminar($id) {
        // No permitir eliminar al admin principal
        if ($id == 1) {
            return false;
        }
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function cambiarEstado($id, $estado) {
        $stmt = $this->db->prepare("UPDATE usuarios SET estado = ? WHERE id_usuario = ?");
        return $stmt->execute([$estado, $id]);
    }
}