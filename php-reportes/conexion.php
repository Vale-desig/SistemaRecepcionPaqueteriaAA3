<?php

$host = "localhost";
$puerto = "3306";
$basedatos = "sistema_recepcion_paqueteria";
$usuario = "root";
$contrasena = "";

try {
    $conexion = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$basedatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

?>