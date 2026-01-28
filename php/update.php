<?php 
    include 'conexion.php';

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
    
    
        $nom = $_POST['nom'];
        $ape = $_POST['ape'];
        $cor = $_POST['cor'];
        $cel = $_POST['cel'];
        $pas = $_POST['pas'];

        $queryUpdate = "UPDATE usuarios SET nombre = '$nom', apellidos = '$ape', correo = '$cor', celular = '$cel',
                        contraseña = '$pas' WHERE username = '$idmatricula'";

        /*if(!mysqli_query($conex, $queryUpdate)){
            echo "Error: ".$queryUpdate, mysqli_error($conex)."<br>";
        }
        else {
            echo "Registro Almacenado con exito";
            echo '
                    <script>
                    alert("Registro Almacenado con Exito");
                    window.location = "read_profile.php";
                    </scrip>
                    ';
        }*/

        // Ejecutar la consulta
        if ($conex->query($queryUpdate) === TRUE) {
            //echo "Registro Almacenado con exito";
           echo ' 
                        <script>
                    alert("Registro Almacenado con Exito");
                    window.location = "../read_profile.php";
                    </script>
                    '; 
        } else {
            echo "Error al actualizar datos: " . $conex->error;
        }
  
    

?>