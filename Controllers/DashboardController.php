<?php
// /Controllers/DashboardController.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../Models/Producto.php';

class DashboardController {
    public function index() {
        /** @var Database $database */
        $database = new Database();
        
        /** @var PDO $db */
        $db = $database->getConnection();
        
        $modeloProducto = new Producto($db);
        $alertas = $modeloProducto->obtenerStockBajo();
        $totalAlertas = count($alertas);
        
        // Carga la vista directamente
        require_once __DIR__ . '/../Views/dashboard/index.php';
    }
}

$dashboard = new DashboardController();
$dashboard->index();