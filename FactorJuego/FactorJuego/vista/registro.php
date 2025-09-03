<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="/FactorJuego/public/css/registro.css">
    <title>Registro de Usuario</title>
  </head>
  <body>
  <a href="javascript:history.back()" class="btn-back">← Volver</a>
  <div class="container">
    <div class="row">
      <div class="col-lg-10 col-xl-9 mx-auto">
        <div class="card flex-row my-5 shadow rounded-3 overflow-hidden">
          <div class="card-img-left d-none d-md-flex">
            
          </div>
          <div class="card-body p-4 p-sm-5">
            <h5 class="card-title">Registrarse</h5>
            <form action="/FactorJuego/controlador/UsuarioController.php?action=guardar" method="POST">

              <div class="custom-input-group">
                <label for="inputUsername">Usuario</label>
                <input type="text" id="inputUsername" name="usuario" required autofocus>
              </div>

              <div class="custom-input-group">
                <label for="inputEmail">Correo Electrónico</label>
                <input type="email" id="inputEmail" name="correo" required>
              </div>

              <div class="custom-input-group">
                <label for="inputPassword">Password</label>
                <input type="password" id="inputPassword" name="password" required>
              </div>

              <div class="mt-4">
                <button class="custom-button" type="submit">Registrarse</button>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>