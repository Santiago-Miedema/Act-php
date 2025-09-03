<?php
$id = $_GET['id'];
session_start();
?>


<form action="actualizar_email.php" method="post">
    <label>Nuevo email:</label>
    <input type="email" name="email" required><br>

    <input type="hidden" name="idAlumno" value="<?php echo $id; ?>">

    <input type="submit" value="Actualizar email">
</form>

<form action="validar.php" method="post">
    <input type="hidden" name="usuario" value="<?php echo $_SESSION['usuario']; ?>">
    <input type="hidden" name="clave" value="<?php echo $_SESSION['clave']; ?>">
    <button type="submit">Volver</button>
</form>
