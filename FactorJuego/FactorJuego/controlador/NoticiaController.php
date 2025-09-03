<?php
require_once '../modelo/NoticiaModel.php';
require_once '../modelo/ComentarioModel.php';

class NoticiaController {
    private $conexion;
    private $noticiaModel;
    private $comentarioModel;

    public function __construct() {
        $this->conexion = new mysqli("localhost", "root", "", "blog_barca");
        if ($this->conexion->connect_error) {
            die("Conexión fallida: " . $this->conexion->connect_error);
        }
        $this->noticiaModel     = new NoticiaModel($this->conexion);
        $this->comentarioModel  = new ComentarioModel($this->conexion);
    }

    public function listar() {
        return $this->noticiaModel->obtenerNoticias();
    }

    public function detalle($id) {
        $noticia = $this->noticiaModel->obtenerNoticiaPorId($id);
        if (!$noticia) {
            echo "Noticia no encontrada.";
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario   = $_POST['usuario'];
            $contenido = $_POST['contenido'];
            $this->comentarioModel->agregarComentario($id, $usuario, $contenido);
            header("Location: /FactorJuego/controlador/NoticiaController.php?action=detalle&id={$id}");
            exit;
        }
        $comentarios = $this->comentarioModel->obtenerComentariosPorNoticia($id);
        return ['noticia' => $noticia, 'comentarios' => $comentarios];
    }

    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];
            $video = $_POST['video'];
    
            $video_embed = $this->convertirYoutubeAEmbed($video);
    
            $imagen = $_FILES['imagen']['name'];
            $ruta_temp = $_FILES['imagen']['tmp_name'];
            $ruta_final = "../IMG/" . $imagen;
    
            if (move_uploaded_file($ruta_temp, $ruta_final)) {
                if ($this->noticiaModel->agregarNoticia($titulo, $descripcion, $imagen, $video_embed)) {
                    echo "✅ Noticia guardada correctamente. <a href='/FactorJuego/controlador/NoticiaController.php'>Volver</a>";
                } else {
                    echo "❌ Error al guardar en la base de datos.";
                }
            } else {
                echo "❌ Error al subir la imagen.";
            }
        }
    }
    
    public function convertirYoutubeAEmbed($url) {
        preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
        
        if (isset($matches[1])) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        } else {
            return ''; 
        }
    }
    

    public function editar($id) {
        $noticia = $this->noticiaModel->obtenerNoticiaPorId($id);
        if (!$noticia) {
            echo "Noticia no encontrada.";
            exit;
        }
        include '../modelo/editar_noticia.php';
    }

    public function actualizar() {
        if (isset($_POST['id'])) {
            $id          = $_POST['id'];
            $titulo      = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];
            $video       = $_POST['video'];

            if (!empty($_FILES['imagen']['name'])) {
                $imagen      = $_FILES['imagen']['name'];
                $ruta_imagen = '../IMG/' . basename($imagen);
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen);
            } else {
                $old       = $this->noticiaModel->obtenerNoticiaPorId($id);
                $ruta_imagen = $old['imagen'];
            }

            $this->noticiaModel->actualizar($id, $titulo, $descripcion, $ruta_imagen, $video);
            header("Location: /FactorJuego/controlador/NoticiaController.php");
            exit;
        }
    }

    public function eliminar($id) {
        $this->noticiaModel->eliminar($id);
        header("Location: /FactorJuego/controlador/NoticiaController.php");
        exit;
    }
}

$controller = new NoticiaController();

$action = $_GET['action'] ?? '';
switch ($action) {
    case 'agregar':
        $controller->agregar();
        break;
    case 'detalle':
        if (isset($_GET['id'])) {
            $data       = $controller->detalle($_GET['id']);
            $noticia    = $data['noticia'];
            $comentarios= $data['comentarios'];
            include '../vista/detalle.php';
        }
        break;
    case 'editar':
        if (isset($_GET['id'])) {
            $controller->editar($_GET['id']);
        }
        break;
    case 'actualizar':
        $controller->actualizar();
        break;
    case 'eliminar':
        if (isset($_GET['id'])) {
            $controller->eliminar($_GET['id']);
        }
        break;
    default:
        $noticias = $controller->listar();
        include '../vista/web.php';
}