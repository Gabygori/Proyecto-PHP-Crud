<?php
require '../config/database.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Modal</title>
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="container py-3">
        <h2 class="text-center">Peliculas</h2>
    </div>
<div class="row justify-content-end">
    <div class="col-auto">
        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoModal"><i class="fa-solid fa-circle-plus"></i> Nuevo registro</a>
    </div>
</div>

    <table class="table table-sm table-striped table-hover mt-4">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Genero</th>
                <th>Poster</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- More rows as needed -->
        </tbody>
    </table>

<?php
$sqlgenero = "SELECT id, nombre FROM genero";
$genero = $conn->query($sqlgenero);
?>
<!-- Include the modal -->
<?php include 'nuevoModal.php'; ?>
<script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>