<?php
header('Content-Type: application/json');
require_once "../config/connection.php";

$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$pass  = $_POST['password'] ?? '';

// Validación básica
if (empty($name) || empty($email) || empty($pass)) {
    echo json_encode(["status" => "error", "message" => "Todos los campos son obligatorios"]);
    exit;
}

try {
    // 1. Encriptar la contraseña (crea una cadena de ~60 caracteres)
    $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);
    
    // 2. Insertar en la base de datos
    // Usamos NOW() para la fecha de registro (date_regis)
    $sql = "INSERT INTO users (name, email, password, date_regis) VALUES (?, ?, ?, NOW())";
    $stmt = $conexion->prepare($sql);
    
    if ($stmt->execute([$name, $email, $hashed_pass])) {
        echo json_encode(["status" => "ok", "message" => "Usuario registrado con éxito"]);
    }

} catch (PDOException $e) {
    // El código 23000 suele ser por violación de integridad (email duplicado)
    if ($e->getCode() == 23000) {
        echo json_encode(["status" => "error", "message" => "El correo ya está registrado"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error en la base de datos: " . $e->getMessage()]);
    }
}