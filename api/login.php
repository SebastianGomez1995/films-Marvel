<?php

session_start();
header('Content-Type: application/json');
require_once "../config/connection.php";

$email = $_POST['email'] ?? '';
$pass = $_POST['password'] ?? '';

if (empty($email) || empty($pass)) {
    echo json_encode(["status" => "error", "message" => "Campos vacíos"]);
    exit;
}

try {
    
    $sql = "SELECT id_user, name, password FROM users WHERE email = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    
    if ($user && password_verify($pass, $user['password'])) {
    
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['user_name'] = $user['name'];
        
        echo json_encode(["status" => "ok"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Correo o contraseña incorrectos"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error en el servidor: " . $e->getMessage()]);
}