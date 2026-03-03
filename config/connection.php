<?php
$host = "localhost";
$dbname = "marvel_db";
$user = "gomez";
$pass = "123456";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<h1>ERROR AL CONECTAR A LA BASE DE DATOS</h1>";
    echo "<h1>". $e->getMessage()."</h1>";
}
?>