<?php
session_start();
require_once "../config/connection.php";

if (!isset($_SESSION['user_id'])) {
    echo "<tr><td colspan='3' class='text-center'>Inicia sesión para ver tu lista</td></tr>";
    exit;
}

$id_user = $_SESSION['user_id'];

$sql = "SELECT f.title, v.date_seen, v.score 
        FROM film_seen v 
        JOIN films_marvel f ON v.id_film = f.id 
        WHERE v.id_user = ? 
        ORDER BY v.date_seen DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_user]);
$vistas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($vistas) > 0) {
    foreach ($vistas as $row) {
        echo "<tr>
                <td>{$row['title']}</td>
                <td>{$row['date_seen']}</td>
                <td><span class='badge bg-primary'>⭐ {$row['score']}</span></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3' class='text-center'>Aún no has marcado películas como vistas.</td></tr>";
}