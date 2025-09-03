<?php
// Conectarse a la base de datos "instituto"
$conexion = mysqli_connect("localhost", "root", "", "instituto");

// Obtener el ID del alumno y el nuevo nombre desde el formulario
$id = $_POST["idAlumno"];
$nombre = $_POST["nombre"];

// Armar la consulta SQL para actualizar el nombre del alumno con ese ID
$consulta = "UPDATE alumnos SET nombre='$nombre' WHERE idAlumno=$id";

// Ejecutar la consulta en la base de datos
mysqli_query($conexion, $consulta);

// Mostrar mensaje de confirmación al usuario
echo "Nombre actualizado.<br>";

// Enlace para volver al login
echo "<a href='index.html'>Volver al login</a>";
?>


