<?php
$conexion = mysqli_connect("localhost", "root", "", "instituto");

$id = $_POST["idAlumno"];
$nombre = $_POST["nombre"];
$email = $_POST["email"];

$consulta = "UPDATE alumnos SET nombre='$nombre', Email='$email' WHERE idAlumno=$id";
mysqli_query($conexion, $consulta);

echo "Datos actualizados.<br>";
echo "<a href='index.html'>Volver al login</a>";
?>
