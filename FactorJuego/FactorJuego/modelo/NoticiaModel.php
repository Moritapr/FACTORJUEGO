<?php
class NoticiaModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function agregarNoticia($titulo, $descripcion, $imagen, $video) {
        $stmt = $this->conexion->prepare("INSERT INTO noticias (titulo, descripcion, imagen, video) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $titulo, $descripcion, $imagen, $video);
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function obtenerNoticias() {
        $resultado = $this->conexion->query("SELECT * FROM noticias ORDER BY fecha DESC");
        return $resultado;
    }

    public function obtenerNoticiaPorId($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM noticias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $noticia = $resultado->fetch_assoc();
        $stmt->close();
        return $noticia;
    }

    public function actualizar($id, $titulo, $descripcion, $imagen, $video) {
        $stmt = $this->conexion->prepare("UPDATE noticias SET titulo = ?, descripcion = ?, imagen = ?, video = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $titulo, $descripcion, $imagen, $video, $id);
        $stmt->execute();
        $stmt->close();
    }
    

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM noticias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>
