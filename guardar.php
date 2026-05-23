<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    
    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock) 
            VALUES ('$nombre', '$descripcion', '$precio', '$stock')";
    
    if (mysqli_query($conexion, $sql)) {
        header("Location: index.php?mensaje=Guardado");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>