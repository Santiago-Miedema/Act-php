<?php
$conexion = mysqli_connect("localhost", "root", "", "instituto");

$id = $_POST["idAlumno"];
$email = $_POST["email"];

$consulta = "UPDATE alumnos SET Email='$email' WHERE idAlumno=$id";
mysqli_query($conexion, $consulta);

echo "Email actualizado.<br>";
echo "<a href='index.html'>Volver al login</a>";
?>
