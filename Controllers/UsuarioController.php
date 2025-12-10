<?php
// /Controllers/UsuarioController.php
ob_start();
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../Models/Usuario.php';

class UsuarioController {
    private $modelo;
    private $redirect_self = "/Covema/Controllers/UsuarioController.php";

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->modelo = new Usuario($db);
    }

    public function index() {
        $termino = $_GET['q'] ?? null;
        $usuarios = $termino ? $this->modelo->buscar($termino) : $this->modelo->listar();
        $usuarioEditar = isset($_GET['id']) ? $this->modelo->obtenerPorId($_GET['id']) : null;
        
        require_once __DIR__ . '/../Views/usuarios/index.php';
    }

    public function procesarCrear($data) {
        if ($this->modelo->crear($data)) {
            header("Location: {$this->redirect_self}?status=creado");
            exit;
        } else {
            header("Location: {$this->redirect_self}?status=error");
            exit;
        }
    }

    public function procesarActualizar($id, $data) {
        if ($this->modelo->actualizar($id, $data)) {
            header("Location: {$this->redirect_self}?status=actualizado");
            exit;
        } else {
            header("Location: {$this->redirect_self}?status=error");
            exit;
        }
    }

    public function procesarEliminar($id) {
        if ($this->modelo->eliminar($id)) {
            header("Location: {$this->redirect_self}?status=eliminado");
            exit;
        } else {
            header("Location: {$this->redirect_self}?status=error_admin");
            exit;
        }
    }
}

$controlador = new UsuarioController();

// === MANEJO DE ACCIONES ===
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $controlador->procesarEliminar((int)$_GET['id']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion'])) {
    $data = [
        'nombre' => $_POST['nombre'],
        'usuario' => $_POST['usuario'],
        'password' => $_POST['password'] ?? '',
        'rol' => $_POST['rol'],
        'estado' => $_POST['estado'] ?? 1
    ];

    if ($_POST['accion'] == 'crear') {
        $controlador->procesarCrear($data);
    }
    
    if ($_POST['accion'] == 'actualizar') {
        $controlador->procesarActualizar($_POST['id_usuario'], $data);
    }
}

$controlador->index();
ob_end_flush();