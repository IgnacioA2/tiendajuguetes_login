<?php 
        include("conexion.php");

        if(isset($_POST['ingresar'])){

            if(
                strlen($_POST['nameC']) >= 1 &&
                strlen($_POST['surnames']) >= 1 &&
                strlen($_POST['usuario']) >= 1 &&
                strlen($_POST['email']) >= 1 &&
                strlen($_POST['phone']) >= 1 &&
                strlen($_POST['password']) >= 1 
            ){
                $nom = trim($_POST['nameC']);
                $ape = trim($_POST['surnames']);
                $usu = trim($_POST['usuario']);
                $corr = trim($_POST['email']);
                $cel = trim($_POST['phone']);
                $cont = trim($_POST['password']);
                
                $consulta = "INSERT INTO usuarios (nombre, apellidos, username, correo, celular, contraseña)
                    VALUES('$nom', '$ape', '$usu', '$corr', '$cel', '$cont')";

                $verificar_user = mysqli_query($conex, "SELECT * FROM usuarios WHERE username = '$usu'");
                    if(mysqli_num_rows($verificar_user) > 0){
                    echo'
                    <script>
                    alert("Este usuario ya esta registrado, intentalo con otro diferente");
                    window.location = "registro.php";
                    </script>
                    ';
                    exit(); //Imprime un mensaje y termina el script actual
                }

                    $resultado = mysqli_query($conex, $consulta);
                    if($resultado){
                        echo'
                        <script>
                        alert("Tu registro se a completado");
                        window.location = "login.php";
                        </script>
                        ';
                    }else{
                        ?> 
                            <h3 class="error">Ocurrio un error</h3>
                            <?php
                    }                
            }else{
                ?>
                <h3>Llena todos los campos</h3>
                <?php
            }
        }
?>