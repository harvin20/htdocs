<?php
$servidor = "localhost";
$usuario_bd = "root";
$clave_bd = "";
$nombre_bd = "bd_cenote";

try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$nombre_bd;charset=utf8", $usuario_bd, $clave_bd);
    
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $error) {
    die("Error de conexión con la base de datos: " . $error->getMessage());
}
?>