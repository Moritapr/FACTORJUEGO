<?php
// $noticias viene de NoticiaController->listar()
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <title>FactorJuego - Noticias Deportivas</title>
  <link href="/FactorJuego/public/css/estilos.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body>

<header>
  <h1>FactorJuego - Noticias Deportivas</h1>
  <a href="/FactorJuego/controlador/UsuarioController.php?action=registro">Iniciar Sesión / Registro</a>
  <nav style="margin-top: 20px;">
    <div style="display: flex; justify-content: center; gap: 40px; margin-top: 20px;">
      <a href="#" style="color: var(--lv-cream); text-decoration: none;">Inicio</a>
      <a href="#" style="color: var(--lv-cream); text-decoration: none;">Noticias</a>
      <a href="#" style="color: var(--lv-cream); text-decoration: none;">Contacto</a>
    </div>
  </nav>
</header>

<div id="carruselNoticias" class="carousel slide mt-4" data-bs-ride="carousel" data-bs-interval="3000"
     style="width: 80%; max-width: 800px; margin: 0 auto; border-radius: 20px; overflow: hidden; box-shadow: var(--neo-shadow-out); border: 2px solid var(--lv-gold);">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="/FactorJuego/IMG/barca.png" class="d-block w-100" alt="barca"
           style="height: 300px; object-fit: cover;">
    </div>
    <div class="carousel-item">
      <img src="/FactorJuego/IMG/clasico.jpg" class="d-block w-100" alt="clásico"
           style="height: 300px; object-fit: cover;">
    </div>
    <div class="carousel-item">
      <img src="/FactorJuego/IMG/bvsb.png" class="d-block w-100" alt="bvsb"
           style="height: 300px; object-fit: cover;">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carruselNoticias" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carruselNoticias" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<div class="text-end p-3">
  <a class="btn btn-success" href="/FactorJuego/vista/agregar.php">Agregar Noticia</a>
</div>

<?php if (isset($_GET['mensaje'])): ?>
  <div class="alert alert-success text-center">
    <?= htmlspecialchars($_GET['mensaje']) ?>
  </div>
<?php endif; ?>

<main class="d-flex flex-wrap justify-content-center">
  <?php if (!empty($noticias)): ?>
    <?php while ($fila = $noticias->fetch_assoc()): ?>
      <div class="card m-3" style="width: 18rem;">
        <?php if (!empty($fila['video'])): ?>
          <?php if (strpos($fila['video'], 'youtube') !== false): ?>
            <iframe class="card-img-top" width="100%" height="200" src="<?= $fila['video'] ?>" frameborder="0" allowfullscreen></iframe>
          <?php else: ?>
            <video class="card-img-top" width="100%" height="200" controls>
              <source src="<?= $fila['video'] ?>" type="video/mp4">
            </video>
          <?php endif; ?>
        <?php else: ?>
          <img class="card-img-top" src="/FactorJuego/IMG/<?= $fila['imagen'] ?>" alt="Imagen de la noticia">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= $fila['titulo'] ?></h5>
          <p class="card-text"><?= substr($fila['descripcion'], 0, 100) . '...' ?></p>
          <a href="/FactorJuego/controlador/NoticiaController.php?action=detalle&id=<?= $fila['id'] ?>" class="btn btn-primary">Leer más</a>
          <div class="mt-2">
            <a href="/FactorJuego/controlador/NoticiaController.php?action=editar&id=<?= $fila['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
            <a href="/FactorJuego/controlador/NoticiaController.php?action=eliminar&id=<?= $fila['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar esta noticia?')">🗑 Eliminar</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No hay noticias para mostrar.</p>
  <?php endif; ?>

  
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
