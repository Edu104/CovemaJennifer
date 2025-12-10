<?php
// /config/db.php

class Database {
    private $servidor = "localhost";
    private $usuario_db = "root";
    private $password_db = "";
    private $nombre_db = "covema_db";
    public $conexion;

    /**
     * @return PDO
     */
    public function getConnection() {
        $this->conexion = null;
        try {
            $dsn = "mysql:host=" . $this->servidor . ";dbname=" . $this->nombre_db . ";charset=utf8";
            $this->conexion = new PDO($dsn, $this->usuario_db, $this->password_db);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
        return $this->conexion;
    }
}