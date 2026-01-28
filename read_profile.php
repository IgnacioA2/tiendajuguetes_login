<?php 
    include 'php/conexion.php';

    session_start(); 
    
    $idmatricula =  $_SESSION['usuario'];
    
    $querySQL = "SELECT * FROM usuarios WHERE username = '$idmatricula'";
    $result = $conex->query($querySQL);
    $row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INICIO</title>
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style3.css">
    <script src="https://kit.fontawesome.com/7d4ed45581.js" crossorigin="anonymous"></script>
    
    <script>
		function verhorafor12() {
			var fecha = new Date();
			var hora = fecha.getHours();
			var minutos = fecha.getMinutes();
			var segundos = fecha.getSeconds();
			var dianoche = "AM";
			if (hora > 12) {
				hora = hora - 12;
				dianoche = "PM";
			}
			if (hora === 0) {
				hora = 12;
			}
			var tothora = hora + ":" + minutos + ":" + segundos + " " + dianoche;
			document.getElementById("hora").innerHTML = tothora;
		}
	</script>
    
</head>
<body id="body" onload="setInterval(verhorafor12, 1000);" >

    <header>
        <div class="icon__menu">
            <i class="fa-solid fa-bars" id="btn_open"></i>
        </div> 
        <img src="img/logoc.png" alt="" width="90px" style="text-align: left;">
    </header>
    <br> 

<div class="menu__side" id="menu_sidee">
        <!--ALMACENA EL NOMBRE DE LA PAGINA-->
        <div class="name__page">
                <h4></h4>
                
        </div>
        <!--CONTENEDOR DEL MENU LATERAL-->
    <div class="options__menu">
            <!--ICONO DE LA CASA-->
            <a href="bienvenido.php" >
                <div class="option">
                    <i class="fas fa-home" tittle="Inicio"></i>
                    <h4>Inicio</h4>
                </div>
            </a>

            <!--ICONO DEL PORTAFOLIO-->
            <a href="read_profile.php" class="selected">
                <div class="option">
                    <i class="fa-solid fa-user"></i>    
                    <h4>Perfil</h4>
                </div>
            </a>

            <?php 
            if($idmatricula == "1admi"){
            echo "<a href='usuarios_tabla.php'>";
            echo "   <div class='option'>";
            echo "        <i class='fa-solid fa-users'></i></i>";    
            echo "        <h4>Usuarios</h4>";
            echo "   </div>";
            echo "</a>";
            }
            ?>

            <!--ICONO DE VIDEO-->
            <a href="modificar_usu.php">
                <div class='option'>
                    <i class='fa-solid fa-pen-to-square'></i>
                    <h4>Editar perfil</h4>
                    </div>
            </a>

            <!--ICONO DEL CONTACTO-->
            <a href="contacto.php">
                <div class="option">
                    <i class="fas fa-id-badge" tittle="Contacto"></i>
                    <h4>Contacto</h4>
                </div>
            </a>

            <!--ICONO DE NOSOTROS-->
            <a href="php/cerrar_sesion.php">
                <div class="option">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <h4>Cerrar sesión</h4>
                </div>
            </a>

    </div>

</div>
<br> <br> <br>
<div class="wrapper">
        <form action="">
            <h2>Mi perfil</h2>
            <div class="input-box">
                <div class="input-field">
                    <input type="text" placeholder="Nombre:  <?php echo $row["nombre"]; ?>" readonly>
                    <i class='fa-regular fa-user fa-lg' style='color: #0e65fb;'></i>
                </div>
                <div class="input-field">
                    <input type="text" placeholder="Apellidos: <?php echo $row["apellidos"]; ?>" readonly>
                    <i class='fa-regular fa-user fa-lg' style='color: #0e65fb;'></i>
                </div>
            </div>    
            <div class="input-box">
                <div class="input-field">
                    <input type="email" placeholder="Username: <?php echo $row["username"]; ?>" readonly>
                    <i class="fa-solid fa-circle-user" style='color: #0e65fb;'></i>
                </div>
                <div class="input-field">
                    <input type="number" placeholder="Correo: <?php echo $row["correo"]; ?>" readonly>
                    <i class='fa-regular fa-envelope fa-lg' style='color: #0e65fb;'></i>
                </div>
            </div>    
            <div class="input-box">
                <div class="input-field">
                    <input type="password" placeholder="Celular: <?php echo $row["celular"]; ?>" readonly>
                    <i class='fa-solid fa-mobile-screen fa-lg' style='color: #0e65fb;'></i>
                </div>
                <div class="input-field">
                    <input type="password" id="password" value=<?php echo $row["contraseña"]; ?> readonly>
                    <i class="fa-solid fa-lock" style='color: #0e65fb;'></i> 
                </div>
                <div class="CheckBox1">
                    <input type="checkbox" onclick="verpassword()"> Mostrar password
                </div>  
            </div>
            <!--<label for="">
                <input type="checkbox" name="" id=""> I hereby declare
            </label>

            <button type="submit" class="btn">Register</button>-->
        </form>

    </div>



<script src="js/script1.js"></script>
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


</html>