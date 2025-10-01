<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de CRUD </title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border-radius: 1rem;
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>
    <div class="container text-center">
        <div class="card shadow-lg border-0 p-5 bg-light">
            <div class="card-body">
                <h1 class="mb-4 text-primary">📋 Versión 3 - CRUD Final con diseño</h1>
                <p class="lead text-muted">Bienvenido, selecciona una opción para comenzar:</p>
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="listar.php" class="btn btn-dark btn-lg">📑 Listar registros</a>
                    <a href="insertar.php" class="btn btn-success btn-lg">➕ Insertar registro</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
