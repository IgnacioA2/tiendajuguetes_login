<?php
include('php/conexion.php');
include("bienvenido.php");
?>
<html>
<title>MI SITIO</title>
<style>
	table
{
	border-collapse: collapse;
	width: 100%; 
	margin: 0 auto;
	background-color: white;
	box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
th
{
	background-color: #1455B9;
	color: white;
}
th, td 
{
	padding: 10px;
	text-align: center;
	border-bottom: 1px solid #dddddd;
}
.ContenedorTabla 
{
	margin-left: auto;
	margin-right: auto;
	max-width:1260px;
	width: 100%; 
		
}
.BotonesUsuarios
{	
	text-align:center;
	display: inline-block;
	background:green;
	padding: 6px 10px;
	border-radius:6px;
	text-decoration: none;
	color:white;
	border:2px solid black;
	cursor:pointer;
	font-size: 16px;
}


</style>
<body>

<div class="ContenedorPrincipal">	
<?php
 
    $filasmax = 5;
 
    if (isset($_GET['pag'])) 
	{
        $pagina = $_GET['pag'];
    } else 
	{
        $pagina = 1;
    }
 
 if(isset($_POST['btnbuscar']))
{
$buscar = $_POST['txtbuscar'];

 $sqlusu = mysqli_query($conex, "SELECT * FROM usuarios where username = '".$buscar."'");

}
else
{
 $sqlusu = mysqli_query($conex, "SELECT * FROM usuarios ORDER BY nombre ASC LIMIT " . (($pagina - 1) * $filasmax)  . "," . $filasmax);
}
 
    $resultadoMaximo = mysqli_query($conex, "SELECT count(*) as num_usuarios FROM usuarios");
 
    $maxusutabla = mysqli_fetch_assoc($resultadoMaximo)['num_usuarios'];
	
    ?>
	<div class="ContenedorTabla" >
	<form method="POST">
	<h1>Lista de usuariosss</h1>
	
	
	<div style="text-align:left">
	<a href="usuarios_tabla.php" class="BotonesUsuarios">Inicio de la tabla</a>
	
	<input class="BotonesUsuarios" type="submit" value="Buscar" name="btnbuscar">
	<input class="CajaTexto" type="text" name="txtbuscar"  placeholder="Ingresar username" autocomplete="off" style='width:20%'>
	</div>
			</form>
    <table>
			<tr>
			<th>Nombree</th>
			<th>Username</th>
			<th>Correo</th>
            <th>Password</th>
			<th>Acción</th>
			</tr>

        <?php

        while ($mostrar = mysqli_fetch_assoc($sqlusu)) 
		{
			
            echo "<tr>";
            echo "<td>".$mostrar['nombre']."</td>";
			echo "<td>".$mostrar['username']."</td>";
			echo "<td>".$mostrar['correo']."</td>";
			echo "<td>*****</td>";    
            echo "<td style='width:24%'>
			<a class='BotonesUsuarios' href=\"usuario_read.php?correo=$mostrar[correo]&pag=$pagina\">Ver</a> 
			<a class='BotonesUsuarios' href=\"usuarios_modificar.php?correo=$mostrar[correo]&pag=$pagina\">Modificar</a> 
			<a class='BotonesUsuarios' href=\"php/usuarios_eliminar.php?correo=$mostrar[correo]&pag=$pagina\" onClick=\"return confirm('¿Estás seguro de eliminar a $mostrar[nombre]?')\">Eliminar</a>
			</td>";  
			
        }
        ?>
    </table>
	<div style='text-align:right'>
	<br>
	<?php echo "Total de usuarios: ".$maxusutabla;?>
	</div>
	</div>
<div style='text-align:right'>
<br>
</div>
<div style="text-align:center">
<?php
if (isset($_GET['pag'])) {
if ($_GET['pag'] > 1) {
 ?>
<a class="BotonesUsuarios" href="usuarios_tabla.php?pag=<?php echo $_GET['pag'] - 1; ?>">Anterior</a>
<?php
} 
else 
{
?>
<a class="BotonesUsuarios" href="#" style="pointer-events: none">Anterior</a>
<?php
}
?>
 
 <?php
} 
else 
{
?>
<a class="BotonesUsuarios" href="#" style="pointer-events: none">Anterior</a>
<?php
}
 
if (isset($_GET['pag'])) {
if ((($pagina) * $filasmax) < $maxusutabla) {
?>
<a class="BotonesUsuarios" href="usuarios_tabla.php?pag=<?php echo $_GET['pag'] + 1; ?>">Siguiente</a>
<?php
} else {
?>
<a class="BotonesUsuarios" href="#" style="pointer-events: none">Siguiente</a>
<?php
}
?>
<?php
} else {
?>
<a class="BotonesUsuarios" href="usuarios_tabla.php?pag=2">Siguiente</a>
<?php
}
?>
</div>
</div>

</body>
</html>