<?php
include "conexion.php";

$id = $_GET['id'];
$sql = "DELETE FROM personas WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: listar.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
