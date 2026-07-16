<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $consulta = $conexion->prepare("SELECT * FROM administradores WHERE usuario = ?");
    $consulta->execute([$usuario]);
    $admin = $consulta->fetch(PDO::FETCH_ASSOC);


    if ($admin && $contrasena === $admin['contrasena']) {
        $_SESSION['usuario_admin'] = $admin['usuario'];
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Datos incorrectos'); window.location.href='index.php';</script>";
    }
}
?>