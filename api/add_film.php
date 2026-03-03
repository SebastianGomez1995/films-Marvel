<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once "../config/connection.php"; 

$id = $_POST['id'] ?? '';
$title = $_POST['title'] ?? '';
$duration = $_POST['duration'] ?? 0;
$date_ = $_POST['date_'] ?? '';
$summary = $_POST['summary'] ?? '';
$image_url = $_POST['image_url'] ?? '';

try {
    if (!empty($id)) {
        $sql = "UPDATE films_marvel SET title=?, duration=?, date_=?, summary=?, image_url=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $result = $stmt->execute([$title, $duration, $date_, $summary, $image_url, $id]);
    } else {
        $sql = "INSERT INTO films_marvel (title, duration, date_, summary, image_url) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $result = $stmt->execute([$title, $duration, $date_, $summary, $image_url]);
    }

    if ($result) {
        echo json_encode(["status" => "ok"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Fallo en la ejecución"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>