<?php
$usuario = $_POST["usuario"];
$clave = $_POST["clave"];

session_start();
$_SESSION["usuario"] = $usuario;
$_SESSION["clave"] = $clave;

$conexion = mysqli_connect("localhost", "root", "", "instituto");

$rs = mysqli_query($conexion, "SELECT * FROM alumnos WHERE dni='$usuario' AND clave='$clave'");

if (mysqli_num_rows($rs) == 1) {
    $row = mysqli_fetch_assoc($rs);
    echo "Bienvenido " . $row['nombre'] . "<br>";

    $idAlumno = $row['idAlumno'];

    echo "<h3>Materias:</h3>";

    $rsMaterias = mysqli_query($conexion, "SELECT * FROM materias WHERE idAlumno=$idAlumno");

    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Materia</th><th>Nota</th><th>Fecha</th></tr>";

    while ($materia = mysqli_fetch_assoc($rsMaterias)) {
        echo "<tr>";
        echo "<td>" . $materia['Materia'] . "</td>";
        echo "<td>" . $materia['Nota'] . "</td>";
        echo "<td>" . $materia['Fecha'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    echo "<br><a href='editar_nombre.php?id=$idAlumno'><button>Editar nombre</button></a>";
    echo "<a href='editar_email.php?id=$idAlumno'><button>Editar email</button></a>";
    echo "<a href='cambiar_clave.php?id=$idAlumno'><button>Cambiar clave</button></a>";
    echo '<form action="index.html" method="get">
        <button type="submit">Cerrar sesión / Volver al login</button>
      </form>';
} else {
    echo "Usuario o clave incorrecto";
    echo '<form action="index.html" method="get">
        <button type="submit">Cerrar sesión / Volver al login</button>
      </form>';
}
?>

