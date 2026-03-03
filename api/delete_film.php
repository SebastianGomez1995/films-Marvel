<?php
require_once "../config/connection.php";

$id = $_POST['id'] ?? '';

if (!empty($id)) {
    try {
        $sql = "DELETE FROM films_marvel WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $result = $stmt->execute([$id]);

        if ($result) {
            echo json_encode(["status" => "ok"]);
        } else {
            echo json_encode(["status" => "error", "message" => "No se pudo eliminar"]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
}
?>