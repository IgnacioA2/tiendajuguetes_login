<?php 
    include 'php/conexion.php';
    session_start(); //inicializando la sesion

    if(!isset($_SESSION['usuario'])){ //si no existe la variable de seion usuario ejcuta el sig cod
        echo ' 
            <script>
                alert("Debes iniciar sesión");
                window.location = "login.php";
            </script>
        '; //al no encontrar sesion se ejecuta el codigo de arriba
        //window.location - redirigamen a la pagina de login
        session_destroy(); //destruye cualquier sesion que exista
        die(); //el copdigo de abajo no se ejecute    
    }
    $idmatricula =  $_SESSION['usuario'];
    
    $querySQL = "SELECT * FROM usuarios WHERE username = '$idmatricula'";
    $result = $conex->query($querySQL);
    $row = $result->fetch_assoc();

?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link rel="stylesheet" href="css/style2.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-expand-md fixed-top">
        <div class="container-fluid">
          <img src="img/logoc.png" alt="" width="90px">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarTogglerDemo02" >
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <!--<form class="form1" action="index.php">
            <button class="btn btn-outline-success" href="index.php">Inicio</button>
          </form>-->
              <li></li> 
            </ul>
            <form class="form1" action="contacto.php">
              <button class="btn" type="submit">Contacto</button>
            </form>
            <form class="form1" action="registro.php">
              <button class="btn" type="submit">Registro</button>
            </form>
            <form class="form1" action="login.php">
              <button class="btn" type="submit">Login</button>
            </form> 
          </div>
        </div>
      </nav>

      <form action="#" method="POST">
        <div class="clase1">
            <h3>Contactanos</h3>
            <div class="row mb-3">
                <label for="name" name="nombre: " class="col-sm-2 col-form-label col-form-label-sm">Nombre: </label>
                <div class="col-sm-10">
                <input type="text" class="form-control" name="Nombre" id="colFormLabel" placeholder="Nombre">
                </div>
            </div>
            <div class="row mb-3">
                <label for="telefono" name="telefono: " class="col-sm-2 col-form-label col-form-label-sm">Telefono: </label>
                <div class="col-sm-10">
                <input type="number" class="form-control" name="Telefono"  id="colFormLabel" placeholder="Telefono">
                </div>
            </div>
            <div class="row mb-3">
                <label for="dirección" name="dirección:" class="col-sm-2 col-form-label col-form-label-sm">Dirección: </label>
                <div class="col-sm-10">
                <input type="text" class="form-control" name="Dirección" id="colFormLabel" placeholder="Dirección">
                </div>
            </div>
            <div class="row mb-3">
                <label for="correo" name="Correo" class="col-sm-2 col-form-label col-form-label-sm">Correo: </label>
                <div class="col-sm-10">
                <input type="email" class="form-control" name="correo:" id="colFormLabel" placeholder="Correo">
                </div>
            </div>
            <div class="mb-3">
                <label for="mensaje" class="form-label">Mensaje </label>
                <textarea class="form-control" name="Mensaje" id="exampleFormControlTextarea1" rows="3"></textarea>
            </div>
            <input class="button" type="submit"  value="Enviar ">
            <input type="hidden" name="_next" value="http://127.0.0.1:5501/index.php">
            <input type="hidden" name="_captcha" value="false">
         </div>
      </form>

  <!--  caracter especial o numero, minimo rango de ... <form action="https://formsubmit.co/ignaat247@gmail.com" method="POST">
        <h2>Contacto</h2>
        <div class="input_group">
            <label for="name">Nombre</label>
                <input type="text" name="name" id="name" placeholder="Nombre">
            <label for="phone">Teléfono</label>
                <input type="tel" name="phone" id="phone" placeholder="Teléfono">
            <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Email">
            <label for="message">Mensaje</label>
                <textarea name="message" id="message" cols="30" rows="5" placeholder="Mensaje"></textarea>
        <div class="form_text">
            <a href="#">Politica de privacidad</a> 
            <a href="#">Términos y condiciones</a>
        </div>
            <input class="btn" type="submit" value="Enviar">
            <input type="hidden" name="_next" value="http://127.0.0.1:5500/index.html">
            <input type="hidden" name="_captcha" value="false">
        </div>
    </form> -->

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
</html>