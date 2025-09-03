<?php
class ComentarioModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function agregarComentario($noticia_id, $usuario, $contenido) {
        $stmt = $this->conexion->prepare("INSERT INTO comentarios (noticia_id, usuario, contenido) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $noticia_id, $usuario, $contenido);
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function obtenerComentariosPorNoticia($noticia_id) {
        $stmt = $this->conexion->prepare("SELECT * FROM comentarios WHERE noticia_id = ? ORDER BY fecha DESC");
        $stmt->bind_param("i", $noticia_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $comentarios = [];
        while ($row = $resultado->fetch_assoc()) {
            $comentarios[] = $row;
        }
        $stmt->close();
        return $comentarios;
    }
}
?>
