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
    

<div class="menu__side" id="menu_sidee">
        <!--ALMACENA EL NOMBRE DE LA PAGINA-->
        <div class="name__page">
                <h4></h4>
                
        </div>
        <!--CONTENEDOR DEL MENU LATERAL-->
    <div class="options__menu">
            <!--ICONO DE LA CASA-->
            <a href="bienvenido.php" class="selected">
                <div class="option">
                    <i class="fas fa-home" tittle="Inicio"></i>
                    <h4>Inicio</h4>
                </div>
            </a>

            <!--ICONO DEL USUARIO-->
            <a href="read_profile.php">
                <div class="option">
                    <i class="fa-solid fa-user"></i>    
                    <h4>Perfil</h4>
                </div>
            </a>

            <!--ICONO DEL USUARIOS-->
            <?php 
            if($idmatricula == "1admi"){
            echo "<a href='usuarios_tabla.php' class='selected'>";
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

<!--<main class="container_main">
    <h1><?php echo "Bienvenido: ".$row['nombre'].' '.$row['apellidos'];?></h1>
        <br>
        <h3 style="background-color: #fff">La hora del sistema es: <span id="hora"></span></h3>

        
        <div class="columnas">

            <div class="card">
                <img src="toys/dino1.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                    <hr>
                </div>
            </div>
            <div class="card" >
                <img src="toys/dino2.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                    <hr >
                </div>
            </div>
            <div class="card" >
                <img src="toys/dino3.png" class="card-img-top" alt="..." >
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                    <hr >
                </div>
            </div>


            <div class="card">
                <img src="toys/dino1.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                    <hr>
                </div>
            </div>
            <div class="card" >
                <img src="toys/dino2.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                    <hr>
                </div>
            </div>
            <div class="card" >
                <img src="toys/dino3.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                    <hr>
                </div>
            </div>
            
            
            
        </div>

    </main>

    <script src="js/script1.js"></script>
    
</body>


</html>
<!doctype html>