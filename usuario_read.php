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
<tr><th colspan="2">Ver usuario</th></tr>
<tr> 
<td><b>Nombre:</b></td>
<td><?php echo $usunom;?></td>
</tr>
			
<tr> 
<td><b>Correo: </b></td>
<td><?php echo $usucorreo;?></td>
</tr>
<tr>
				
<td colspan="2">
<?php echo "<a class='BotonesUsuarios' href=\"usuarios_tabla.php?pag=$pagina\">Regresar</a>";?>
</td>
</tr>
</table>
</form>
</div>
</body>
</html>