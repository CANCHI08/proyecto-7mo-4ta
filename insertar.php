<?php
include 'conectar.php'
$nombre=$_POST ['cNombre']
$apellido=$_POST ['cApellido']
$=$_POST ['cNombre']
$asunto=$_POST ['cAsunto']
$email=$_POST ['cEmail']
$telefono=$_POST ['cTelefono']
$consulta=$_POST ['cConsulta']
$sql="INSERT INTO consulta
(id, Nombre, Apellido, Asunto, Email, Telefono, Consulta)
VALUES (DEFAULT, '$nombre', '$apellido', '$asunto', '$email', '$telefono', '$consulta')";
$conexion=query($sql);
?>