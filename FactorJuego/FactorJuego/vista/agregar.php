<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Noticia</title>
  <link rel="stylesheet" href="/FactorJuego/public/css/agregar.css">
</head>
<body>
<form action="/FactorJuego/controlador/NoticiaController.php?action=agregar" method="POST" enctype="multipart/form-data">
  <h2>Agregar Noticia</h2>
  <input type="text" name="titulo" placeholder="Título" required>
  <textarea name="descripcion" placeholder="Descripción" rows="5" required></textarea>
  <input type="file" name="imagen" accept="image/*" required>
  <input type="text" name="video" placeholder="Link de video (opcional)">
  <button type="submit">Guardar Noticia</button>
</form>
</body>
</html>
