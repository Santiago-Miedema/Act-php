<?php
$id = $_GET['id'];

session_start();

?>

<form action="actualizar_nombre.php" method="post">
    <label>Nuevo nombre:</label>
    <input type="text" name="nombre" required><br>

    <input type="hidden" name="idAlumno" value="<?php echo $id; ?>">

    <input type="submit" value="Actualizar nombre">
</form>

<form action="validar.php" method="post">
    <input type="hidden" name="usuario" value="<?php echo $_SESSION['usuario']; ?>">
    <input type="hidden" name="clave" value="<?php echo $_SESSION['clave']; ?>">
    <button type="submit">Volver</button>
</form>



