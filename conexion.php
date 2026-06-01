<?php
$conexion = mysqli_connect("mysql", "root", "root", "sistema_productos");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>