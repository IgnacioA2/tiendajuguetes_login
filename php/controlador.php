<?php
session_start();
include("conexion.php");
if(!empty($_POST["btningresar"])){
    if(empty($_POST['username']) && empty($_POST['password'])){
    echo "LOS CAMPOS ESTAN VACIOS";
}else{
    $user = $_POST["username"];
    $passw = $_POST["password"];
    $sqli = $conex->query("SELECT * FROM usuarios WHERE username = '$user' AND contraseña = '$passw'");

    if($datos=$sqli -> fetch_object()){
        $_SESSION['usuario'] = $user;
        header("location: bienvenido.php");
        exit;
    } else{
        echo"USUARIO Y/O CONTRASEÑA INCORRECTAS";
    }
}
}

?>