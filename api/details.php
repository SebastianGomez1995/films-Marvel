<?php
require_once "../config/connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM films_marvel WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

