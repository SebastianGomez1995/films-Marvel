<?php
session_start();
require_once "../config/connection.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Inicia sesión primero"]);
    exit;
}

$id_user = $_SESSION['user_id'];
$id_film = $_POST['id_film'] ?? '';
$score   = $_POST['score'] ?? 0;

if (!empty($id_film)) {
    try {
        $sql = "INSERT INTO film_seen (id_user, id_film, date_seen, score) VALUES (?, ?, NOW(), ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_user, $id_film, $score]);
        echo json_encode(["status" => "ok"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Ya está en tu lista"]);
    }
}