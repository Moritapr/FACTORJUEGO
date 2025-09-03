<?php
class UsuarioModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function registrarUsuario($usuario, $correo, $password) {
        $stmt = $this->conexion->prepare("INSERT INTO usuarios (usuario, correo, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $usuario, $correo, $password);
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }
}
?>
