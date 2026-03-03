<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peliculas Marvel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">
        <h1>
            Peliculas de Marvel
        </h1>

        <div class="d-flex gap-2 mb-4">
            <input id="buscar" class="form-control w-25" placeholder="Buscar Película">
            <button id="btnBuscar" class="btn btn-primary">
                Buscar
            </button>

            <button id="btnAbrirAgregar" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#miModal">
                <i class="bi bi-plus-circle"></i> Agregar
            </button>
        </div>


        <table class="table table table-striped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Duración</th>
                    <th>Fecha</th>
                    <th>Detalles</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="contenido">
            </tbody>
        </table>

    </div>
    <div class="modal fade" id="miModal" tabindex="-1">
        <?php include("templates/form_add.php"); ?>
    </div>
    <div class="modal fade" id="detalleModal">
        <?php include("templates/modal.php"); ?>
    </div>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="toastExito" class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    Película agregada correctamente ✅
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="static/js/app.js"></script>
</body>

</html>