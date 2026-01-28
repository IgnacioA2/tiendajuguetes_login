<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRO</title>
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

<div class="clase1">
    <form action="" method="post">
        <h3 class="form_tittle">Resgistrarse</h3>
        <div class="input_box">
            <input type="text" name="nameC" placeholder="Nombre" required pattern="[a-zA-ZñÑ\s]+" title="Se requiere su nombre(s)">
            <i class='bx bx-body'></i>
        </div>
    <div class="input_box">
            <input type="text" name="surnames" placeholder="Apellidos" required pattern="[a-zA-ZñÑ\s]+" title="Se requiere sus apellidos">
            <i class='bx bx-body'></i> 
        </div> 
        <div class="input_box">
          <input  type="text" name="usuario" minlength="5" maxlength="5"  placeholder="Usuario: 1 núm y 4 letras minusculas" required pattern="[0-9][a-zñ]+" title="un numero y 4 letras minusculas">
          <i class='bx bx-child'></i>
      </div>
        <div class="input_box">
            <input type="email" name="email" placeholder="Correo" required>
            <i class='bx bxs-envelope' ></i>
        </div>
        <div class="input_box">
            <input type="text" name="phone" minlength="10" maxlength="10"  placeholder="Tel. celular" required pattern="[0-9]+" title="Formato erroneo, se requiere 10 digitos">
            <i class='bx bxs-phone'></i>
        </div>
        <div class="input_box">
            <input  type="password" id="password" name="password" placeholder="Contraseña" required>
            <i class='bx bxs-lock'></i>
        </div>

        <div class="CheckBox1">
            <input type="checkbox" onclick="verpassword()"> Mostrar password
        </div>
        
        <input class="button" type="submit" name="ingresar" value="Craer cuenta">
        
        <div class="register_link">
            <p>Ya tengo una cuenta, <a href="login.php">iniciar sesión!</a></p>
        </div>
    </form>
    <?php
    include("php/ingresar.php");
    ?>
</div>

    
</body>

<script>
        function verpassword()
        {
            var tipo = document.getElementById("password");
            if(tipo.type == "password")
            {
                tipo.type = "text";
            }
            else{
                tipo.type = "password";
            }
        }
</script>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
</html>
