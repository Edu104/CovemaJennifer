<?php
// /Controllers/InventarioController.php
ob_start();
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../Models/Producto.php';

class InventarioController {
    private $modelo;
    private $redirect_self = "/Covema/Controllers/InventarioController.php";

    public function __construct() {
        /** @var Database $database */
        $database = new Database();
        
        /** @var PDO $db */
        $db = $database->getConnection();
        
        $this->modelo = new Producto($db);
    }

    public function index() {
        $termino = $_GET['q'] ?? null;
        $productos = $termino ? $this->modelo->buscar($termino) : $this->modelo->listar();
        $productoEditar = isset($_GET['id']) ? $this->modelo->obtenerPorId($_GET['id']) : null;
        
        require_once __DIR__ . '/../Views/inventario/index.php';
    }

    public function procesarCrear($data) {
        if ($this->modelo->crear($data)) {
            header("Location: {$this->redirect_self}?status=creado");
            exit;
        }
    }

    public function procesarActualizar($id, $data) {
        if ($this->modelo->actualizar($id, $data)) {
            header("Location: {$this->redirect_self}?status=actualizado");
            exit;
        }
    }

    public function procesarEliminar($id) {
        // Ejecutamos la eliminación física
        if ($this->modelo->eliminar($id)) {
            header("Location: {$this->redirect_self}?status=eliminado");
            exit;
        } else {
            header("Location: {$this->redirect_self}?status=error_id");
            exit;
        }
    }
}

$controlador = new InventarioController();

// === MANEJO DE ACCIONES ===
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $controlador->procesarEliminar((int)$_GET['id']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion'])) {
    $data = [
        'codigo' => $_POST['codigo'],
        'nombre' => $_POST['nombre'],
        'categoria' => $_POST['categoria'],
        'descripcion' => $_POST['descripcion'],
        'precio' => $_POST['precio'],
        'stock' => $_POST['stock'],
        'stock_minimo' => $_POST['stock_minimo']
    ];

    if ($_POST['accion'] == 'crear') $controlador->procesarCrear($data);
    if ($_POST['accion'] == 'actualizar') $controlador->procesarActualizar($_POST['id_producto'], $data);
}

$controlador->index();
ob_end_flush();