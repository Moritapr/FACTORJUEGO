<?php
require_once '../modelo/UsuarioModel.php';

class UsuarioController {
    private $conexion;
    private $usuarioModel;

    public function __construct() {
        $this->conexion = new mysqli("localhost", "root", "", "blog_barca");
        if ($this->conexion->connect_error) {
            die("Conexión fallida: " . $this->conexion->connect_error);
        }
        $this->usuarioModel = new UsuarioModel($this->conexion);
    }

    public function mostrarFormularioRegistro() {
        include '../vista/registro.php';
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = $_POST['usuario'];
            $correo = $_POST['correo'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            if ($this->usuarioModel->registrarUsuario($usuario, $correo, $password)) {
                echo "✅ Usuario registrado correctamente. <a href='/FactorJuego/controlador/NoticiaController.php'>Bienvenido a este Increible Blog</a>";
            } else {
                echo "❌ Error al registrar usuario.";
            }
        } else {
            echo "⚠️ Método no permitido.";
        }
    }
}

// Manejo de acciones por URL
$controller = new UsuarioController();

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'registro':
        $controller->mostrarFormularioRegistro();
        break;
    case 'guardar':
        $controller->registrar();
        break;
    default:
        echo "Acción no válida o no especificada.";
        break;
}
?>
