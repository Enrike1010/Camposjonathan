<?php
include "conexion.php";

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['confirmar'])) {
        $sql = "DELETE FROM personas WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            header("Location: listar.php");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        header("Location: listar.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar v3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">⚠️ Confirmar eliminación</h4>
            </div>
            <div class="card-body text-center">
                <p class="lead">¿Seguro que deseas eliminar el registro con ID <strong><?= $id ?></strong>?</p>
                <form method="post">
                    <button type="submit" name="confirmar" class="btn btn-danger">🗑 Sí, eliminar</button>
                    <a href="listar.php" class="btn btn-secondary">⬅️ Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
