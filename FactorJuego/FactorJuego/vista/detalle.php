<?php
// $noticia and $comentarios variables are passed from NoticiaController
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $noticia['titulo']; ?> - Barca TV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/FactorJuego/public/css/detalle.css">
</head>
<body>
    <div class="container mt-5">
        <a href="/FactorJuego/controlador/NoticiaController.php" class="btn btn-secondary mb-4">← Volver</a>
        <div class="card mb-4">
            <?php if (isset($noticia) && $noticia !== null): ?>
                <img src="/FactorJuego/IMG/<?php echo $noticia['imagen']; ?>" class="card-img-top" alt="Imagen de la noticia">
                <div class="card-body">
                    <h3 class="card-title"><?php echo $noticia['titulo']; ?></h3>
                    <p class="card-text"><?php echo nl2br($noticia['descripcion']); ?></p>
                    <p class="text-muted">Publicado el: <?php echo $noticia['fecha']; ?></p>
                </div>
            </div>
            <?php else: ?>
                <p>Noticia no encontrada.</p>
            <?php endif; ?>

        <h4>Comentarios</h4>

        <form method="POST" action="/FactorJuego/controlador/NoticiaController.php?action=detalle&id=<?php echo $noticia['id']; ?>" class="mb-4">
            <div class="mb-2">
                <input type="text" name="usuario" class="form-control" placeholder="Tu nombre" required>
            </div>
            <div class="mb-2">
                <textarea name="contenido" class="form-control" rows="3" placeholder="Escribe un comentario..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enviar comentario</button>
        </form>

        <?php if (!empty($comentarios)): ?>
            <?php foreach ($comentarios as $comentario): ?>
                <div class="mb-3 border p-3 rounded">
                    <strong><?php echo htmlspecialchars($comentario['usuario']); ?></strong> dijo:
                    <p><?php echo nl2br(htmlspecialchars($comentario['contenido'])); ?></p>
                    <small class="text-muted"><?php echo $comentario['fecha']; ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay comentarios aún. ¡Sé el primero en comentar!</p>
        <?php endif; ?>
    </div>
</body>
</html>
