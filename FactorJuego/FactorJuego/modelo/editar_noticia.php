<?php
// $noticia viene de NoticiaController->editar($id)
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Noticia</title>
    <link rel="stylesheet" href="../public/css/editar.css">
</head>
<body>
    <h2>Editar Noticia</h2>
    <form action="../controlador/NoticiaController.php?action=actualizar"
          method="POST" enctype="multipart/form-data">
        
        <!-- Campo oculto con el ID -->
        <input type="hidden" name="id" value="<?= $noticia['id'] ?>">

        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo"
               value="<?= htmlspecialchars($noticia['titulo']) ?>" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="6" required><?= 
            htmlspecialchars($noticia['descripcion']) ?></textarea>

        <label for="video">Video (URL de YouTube):</label>
        <input type="text" id="video" name="video"
               value="<?= htmlspecialchars($noticia['video']) ?>">

        <label for="imagen">Imagen (opcional):</label>
        <input type="file" id="imagen" name="imagen">


        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Actualizar Noticia</button>
            <a href="/FactorJuego/controlador/NoticiaController.php" class="btn btn-secondary">
                Cancelar
            </a>
        </div>
    </form>
</body>
</html>

