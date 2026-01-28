<?php 
include("php/conexion.php");
include("usuarios_tabla.php");

$pagina = $_GET['pag'];
$correo = $_GET['correo'];

$querybuscar = mysqli_query($conex, "SELECT * FROM usuarios WHERE correo = '$correo'");
 
while($mostrar = mysqli_fetch_array($querybuscar))
{
	$usunom 	= $mostrar['nombre'];
	$usucorreo 	= $mostrar['correo'];
	$pass 		= $mostrar['contraseña'];
}
?>
<html>
    <style>
    /*CajaPopUp*/
    .contenedor_popup 
    {
    top: 50%;
    left: 50%;
    position: absolute;
    transform: translate(-50%,-50%);
    width:400px; 
    transition: all 0.2s;
    background-color:white;
    }

    .caja_popup2 
    {
    display: block;
    position: absolute;
    padding:0;
    background-color:rgba(0, 0, 0, 0.5); 
    width:100%;
    height:100%;
    }
    </style>
<body>
<div class="caja_popup2">
<form class="contenedor_popup" method="POST">
<table>
<tr><th colspan="2">Modificar usuario</th></tr>
<tr> 
<td>Nombre</td>
<td><input class="CajaTexto" type="text" name="txtnom" value="<?php echo $usunom;?>" required></td>
</tr>
<tr> 
<td>Correo</td>
<td><input class="CajaTexto" type="email" name="txtcorreo" value="<?php echo $usucorreo;?>" readonly></td>
</tr>
<tr> 
<td>Password</td>
<td><input class="CajaTexto" type="password" name="txtpass" value="<?php echo $pass;?>" required></td>
</tr>
<tr>
				
<td colspan="2">
<?php echo "<a class='BotonesUsuarios' href=\"usuarios_tabla.php?pag=$pagina\">Cancelar</a>";?>
<input class="BotonesUsuarios" type="submit" name="btnmodificar" value="Modificar" onClick="javascript: return confirm('¿Deseas modificar este usuario?');">
</td>
</tr>
</table>
</form>
</div>
</body>
</html>

<?php
	
if(isset($_POST['btnmodificar']))
{    
$nom1 		= $_POST['txtnom'];
$correo1 	= $_POST['txtcorreo'];
$pass1 		= $_POST['txtpass'];
      
$querymodificar = mysqli_query($conex, "UPDATE usuarios SET nombre='$nom1',correo='$correo1',contraseña='$pass1' WHERE correo = '$correo1'");
echo "<script>window.location= 'usuarios_tabla.php?pag=$pagina' </script>";
    
}
?>