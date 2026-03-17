
<?php
session_start();
require_once "../config/connection.php";
$is_logged = isset($_SESSION['user_id']);

$registros_por_pagina = 10;

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) {
    $pagina = 1;
}

$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

$offset = ($pagina - 1) * $registros_por_pagina;

if ($buscar != '') {
    $total_sql = "SELECT COUNT(*) FROM films_marvel WHERE title LIKE :buscar";
    $total_stmt = $conexion->prepare($total_sql);
    $total_stmt->bindValue(':buscar', '%' . $buscar . '%', PDO::PARAM_STR);
    $total_stmt->execute();
} else {
    $total_sql = "SELECT COUNT(*) FROM films_marvel";
    $total_stmt = $conexion->query($total_sql);
}

$total_registros = $total_stmt->fetchColumn();
$total_paginas = ceil($total_registros / $registros_por_pagina);


if ($buscar != '') {
    $sql = "SELECT * FROM films_marvel
            WHERE title LIKE :buscar
            ORDER BY date_ ASC
            LIMIT :limit OFFSET :offset";
} else {
    $sql = "SELECT * FROM films_marvel
            ORDER BY date_ ASC
            LIMIT :limit OFFSET :offset";
}

$stmt = $conexion->prepare($sql);

if ($buscar != '') {
    $stmt->bindValue(':buscar', '%' . $buscar . '%', PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$peliculas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php foreach ($peliculas as $data): ?>
    <tr>
        <td><?= htmlspecialchars($data['title']); ?></td>
        <td><?= $data['duration']; ?> min</td>
        <td><?= $data['date_']; ?></td>
        <td>
            <button class="btn btn-warning btn-detalle" data-id="<?= $data['id']; ?>" title="Ver detalles">
                <i class="bi bi-eye-fill"></i>
            </button>
        </td>
        <td>
            <div class="btn-group" role="group">
                <button class="btn btn-outline-success btnEditar" data-id="<?= $data['id']; ?>">
                    <i class="bi bi-pencil"></i>
                </button>

                <?php if ($is_logged): ?>
                    <button class="btn btn-outline-primary btnVista" data-id="<?= $data['id']; ?>" title="Marcar como vista">
                        <i class="bi bi-check2-circle"></i>
                    </button>
                <?php endif; ?>

                <button class="btn btn-outline-danger btnEliminar" data-id="<?= $data['id']; ?>">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </td>
    </tr>
<?php endforeach; ?>

<?php if (count($peliculas) == 0): ?>
    <tr>
        <td colspan="5" class="text-center">No se encontraron resultados</td>
    </tr>
<?php endif; ?>

<nav>
    <ul class="pagination justify-content-center">

        <li class="page-item <?= ($pagina <= 1) ? 'disabled' : '' ?>">
            <a class="page-link pagina-link" data-pagina="<?= $pagina - 1 ?>">
                &laquo;
            </a>
        </li>

        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
            <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                <a class="page-link pagina-link" data-pagina="<?= $i ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($pagina >= $total_paginas) ? 'disabled' : '' ?>">
            <a class="page-link pagina-link" data-pagina="<?= $pagina + 1 ?>">
                &raquo;
            </a>
        </li>

    </ul>
</nav>