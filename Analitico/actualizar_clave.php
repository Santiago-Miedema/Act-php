<?php
$conexion = mysqli_connect("localhost", "root", "", "instituto");

$id = $_POST["idAlumno"];
$clave = $_POST["nueva_clave"];

$consulta = "UPDATE alumnos SET clave='$clave' WHERE idAlumno=$id";
mysqli_query($conexion, $consulta);

echo "Clave actualizada.<br>";
echo "<a href='index.html'>Volver al login</a>";
?>
