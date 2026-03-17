<?php
session_start();
$is_logged = isset($_SESSION['user_id']);
$user_name = $is_logged ? $_SESSION['user_name'] : "";
?>
<!doctype html>
<html lang="es" data-bs-theme="auto">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Peliculas de Marvel</title>

    <link href="static\css\bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="static/css/style.css" rel="stylesheet">
</head>

<body>

    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">
            <i class="bi bi-shield-shaded"></i> Marvel Manager
        </a>
        <ul class="navbar-nav flex-row d-md-none">
            <li class="nav-item text-nowrap">
                <button class="nav-link px-3 text-white" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu">
                    <i class="bi bi-list"></i>
                </button>
            </li>
        </ul>
    </header>

    <div class="container-fluid">
        <div class="row">
            <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
                <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title">Menú</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#sidebarMenu"></button>
                    </div>
                    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
                        <ul class="nav flex-column" >
                            <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center gap-2 active" id="menuCartelera" href="#">
                                        <i class="bi bi-film"></i> Cartelera Marvel
                                    </a>
                                </li>
                            <?php if ($is_logged): ?>
                                
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center gap-2" id="menuMisPeliculas" href="#">
                                        <i class="bi bi-check-circle-fill"></i> Mis Películas Vistas
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <hr class="my-3">

                        <ul class="nav flex-column mb-auto">
                            <?php if ($is_logged): ?>
                                <li class="nav-item px-3 mb-2">
                                    <small class="text-muted text-uppercase">Usuario:
                                        <strong><?= $user_name ?></strong></small>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center gap-2 text-danger" href="api/logout.php">
                                        <i class="bi bi-door-closed"></i> Cerrar Sesión
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center gap-2" href="#" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">
                                        <i class="bi bi-person-lock"></i> Iniciar Sesión / Registro
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" id="mainTitle">Cartelera Marvel</h1>
                    <div id="sectionActions">
                        <button id="btnAbrirAgregar" class="btn btn-success btn-sm" data-bs-toggle="modal"
                            data-bs-target="#miModal">
                            <i class="bi bi-plus-circle"></i> Agregar Película
                        </button>
                    </div>
                </div>

                <div id="searchContainer" class="row mb-4">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input id="buscar" class="form-control" placeholder="Buscar película...">
                            <button id="btnBuscar" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead id="tableHead" class="table-dark">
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
            </main>
        </div>
    </div>

    <div class="modal fade" id="miModal" tabindex="-1">
        <?php include("templates/form_add.php"); ?>
    </div>

    <div class="modal fade" id="detalleModal" tabindex="-1">
        <?php include("templates/modal.php"); ?>
    </div>

    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <ul class="nav nav-pills nav-justified mb-3" id="authTab">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab"
                                data-bs-target="#tabLogin">Entrar</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRegistro">Unirse</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tabLogin">
                            <form id="formLogin">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                                <label>Contraseña</label>
                                <input type="password" name="password" class="form-control mb-2"
                                    placeholder="Contraseña" required>
                                <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="tabRegistro">
                            <form id="formRegister">
                                <label>Nombre</label>
                                <input type="text" name="name" class="form-control mb-2" placeholder="Nombre" required>
                                <label>Email</label>
                                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                                <label>Contraseña</label>
                                <input type="password" name="password" class="form-control mb-2"
                                    placeholder="Contraseña" required>
                                <button type="submit" class="btn btn-success w-100">Crear Cuenta</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="toastExito" class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">Operación exitosa ✅</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script src="static/js/bootstrap.bundle.min.js"></script>
    <script src="static/js/app.js"></script>
</body>

</html>