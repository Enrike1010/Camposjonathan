<?php
include "conexion.php";

$id = $_GET['id'];
$sql = "SELECT * FROM personas WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    $sql = "UPDATE personas SET nombre='$nombre', correo='$correo' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: listar.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar version 3</title>
</head>
<body>
    <h2>Actualizar Persona</h2>
    <form method="post">
        Nombre: <input type="text" name="nombre" value="<?= $row['nombre'] ?>" required><br><br>
        Correo: <input type="email" name="correo" value="<?= $row['correo'] ?>" required><br><br>
        <input type="submit" value="Actualizar">
    </form>
</body>
</html>
