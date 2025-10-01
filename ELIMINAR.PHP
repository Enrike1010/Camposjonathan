<?php
include "conexion.php";

$id = $_GET['id'];

$sql = "DELETE FROM personas WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Registro eliminado correctamente (Versión 1)";
} else {
    echo "Error: " . $conn->error;
}
?>
