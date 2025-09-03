<?php
$id = $_GET['id'];
session_start();
?>

<form action="actualizar_clave.php" method="post">
    <label>Nueva clave:</label>
    <input type="password" name="nueva_clave"><br>

    <input type="hidden" name="idAlumno" value="<?php echo $id; ?>">

    <input type="submit" value="Cambiar clave">
</form>

<form action="validar.php" method="post">
    <input type="hidden" name="usuario" value="<?php echo $_SESSION['usuario']; ?>">
    <input type="hidden" name="clave" value="<?php echo $_SESSION['clave']; ?>">
    <button type="submit">Volver</button>
</form>